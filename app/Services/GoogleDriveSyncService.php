<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\RecordingStatus;
use App\Models\Recording;
use App\Models\Schedule;
use Illuminate\Support\Facades\Http;

final readonly class GoogleDriveSyncService
{
    public function createPendingRecording(Schedule $schedule, ?string $title = null): Recording
    {
        return Recording::query()->create([
            'schedule_id' => $schedule->id,
            'room_id' => $schedule->room_id,
            'title' => $title ?? "{$schedule->title} — {$schedule->starts_at->format('M d, Y')}",
            'duration_seconds' => 0,
            'status' => RecordingStatus::Pending,
        ]);
    }

    public function syncMetadata(
        Recording $recording,
        string $driveFileId,
        int $durationSeconds = 0,
        ?string $driveUrl = null,
    ): Recording {
        $resolvedUrl = $driveUrl ?? $this->buildDriveUrl($driveFileId);
        $token = config('services.google_drive.access_token');

        if (is_string($token) && $token !== '') {
            $response = Http::withToken($token)
                ->acceptJson()
                ->get("https://www.googleapis.com/drive/v3/files/{$driveFileId}", [
                    'fields' => 'id,name,webViewLink,videoMediaMetadata(durationMillis)',
                ]);

            if ($response->failed()) {
                $recording->forceFill([
                    'drive_file_id' => $driveFileId,
                    'status' => RecordingStatus::Failed,
                ])->save();

                return $recording;
            }

            /** @var array{name?: string, webViewLink?: string, videoMediaMetadata?: array{durationMillis?: string|int}} $payload */
            $payload = $response->json();
            $resolvedUrl = $payload['webViewLink'] ?? $resolvedUrl;

            if (isset($payload['videoMediaMetadata']['durationMillis'])) {
                $durationSeconds = (int) round(((int) $payload['videoMediaMetadata']['durationMillis']) / 1000);
            }
        }

        $recording->forceFill([
            'drive_file_id' => $driveFileId,
            'drive_url' => $resolvedUrl,
            'duration_seconds' => max(0, $durationSeconds),
            'status' => RecordingStatus::Synced,
        ])->save();

        return $recording;
    }

    public function markFailed(Recording $recording): Recording
    {
        $recording->forceFill(['status' => RecordingStatus::Failed])->save();

        return $recording;
    }

    public function buildDriveUrl(string $driveFileId): string
    {
        return "https://drive.google.com/file/d/{$driveFileId}/view";
    }
}
