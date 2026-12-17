<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\AttendanceStatus;
use App\Enums\PresenceStatus;
use App\Enums\RecordingStatus;
use App\Enums\RoomType;
use App\Enums\UserRole;
use App\Models\Attendance;
use App\Models\Message;
use App\Models\Recording;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $password = Hash::make('password');

        // 4 Virtual Rooms
        $engineering = Room::query()->create([
            'name' => 'Core Engineering Floor',
            'slug' => 'core-engineering-floor',
            'type' => RoomType::Office,
            'capacity' => 30,
            'is_active' => true,
            'settings' => ['mic_default' => true, 'recording_auto_sync' => true],
        ]);

        $cohortLab = Room::query()->create([
            'name' => 'Cohort Lab A',
            'slug' => 'cohort-lab-a',
            'type' => RoomType::Classroom,
            'capacity' => 40,
            'is_active' => true,
            'settings' => ['mic_default' => false, 'recording_auto_sync' => true],
        ]);

        $briefing = Room::query()->create([
            'name' => 'Executive Briefing',
            'slug' => 'executive-briefing',
            'type' => RoomType::Meeting,
            'capacity' => 12,
            'is_active' => true,
            'settings' => ['mic_default' => true, 'recording_auto_sync' => false],
        ]);

        $studio = Room::query()->create([
            'name' => 'Design & Product Studio',
            'slug' => 'design-product-studio',
            'type' => RoomType::Office,
            'capacity' => 20,
            'is_active' => true,
            'settings' => ['mic_default' => true, 'recording_auto_sync' => true],
        ]);

        // 1 Admin
        $admin = User::query()->create([
            'name' => 'Layla Hassan',
            'email' => 'admin@cirvo.app',
            'password' => $password,
            'role' => UserRole::Admin,
            'presence_status' => PresenceStatus::Online,
            'timezone' => 'UTC',
            'email_verified_at' => now(),
        ]);

        // 2 Managers
        $manager1 = User::query()->create([
            'name' => 'Tariq Al-Mansoor',
            'email' => 'manager1@cirvo.app',
            'password' => $password,
            'role' => UserRole::Manager,
            'presence_status' => PresenceStatus::InRoom,
            'current_room_id' => $engineering->id,
            'timezone' => 'Europe/London',
            'email_verified_at' => now(),
        ]);

        $manager2 = User::query()->create([
            'name' => 'Nadia Karim',
            'email' => 'manager2@cirvo.app',
            'password' => $password,
            'role' => UserRole::Manager,
            'presence_status' => PresenceStatus::InRoom,
            'current_room_id' => $cohortLab->id,
            'timezone' => 'Asia/Riyadh',
            'email_verified_at' => now(),
        ]);

        // 10 Members & Students
        $roster = [
            ['Sara Ahmed', 'sara@cirvo.app', UserRole::Member, PresenceStatus::InRoom, $engineering->id, 'Africa/Cairo'],
            ['Omar Khalid', 'omar@cirvo.app', UserRole::Member, PresenceStatus::InRoom, $engineering->id, 'Asia/Dubai'],
            ['Lina Mansour', 'lina@cirvo.app', UserRole::Member, PresenceStatus::Online, null, 'Europe/Berlin'],
            ['Yusuf Ibrahim', 'yusuf@cirvo.app', UserRole::Member, PresenceStatus::Away, null, 'America/New_York'],
            ['Maya Haddad', 'maya@cirvo.app', UserRole::Member, PresenceStatus::InRoom, $studio->id, 'Europe/Paris'],
            ['Zaid Al-Harbi', 'zaid@cirvo.app', UserRole::Student, PresenceStatus::InRoom, $cohortLab->id, 'Asia/Riyadh'],
            ['Hana El-Sayed', 'hana@cirvo.app', UserRole::Student, PresenceStatus::InRoom, $cohortLab->id, 'Africa/Cairo'],
            ['Karim Nabil', 'karim@cirvo.app', UserRole::Student, PresenceStatus::Online, null, 'Europe/London'],
            ['Rana Darwish', 'rana@cirvo.app', UserRole::Student, PresenceStatus::Offline, null, 'Asia/Amman'],
            ['Adam Samir', 'adam@cirvo.app', UserRole::Student, PresenceStatus::InRoom, $briefing->id, 'UTC'],
        ];

        $membersAndStudents = collect($roster)->map(fn (array $row): User => User::query()->create([
            'name' => $row[0],
            'email' => $row[1],
            'password' => $password,
            'role' => $row[2],
            'presence_status' => $row[3],
            'current_room_id' => $row[4],
            'timezone' => $row[5],
            'email_verified_at' => now(),
        ]));

        // Active & Historical Schedules
        $now = now();

        $liveStandup = Schedule::query()->create([
            'room_id' => $engineering->id,
            'host_id' => $manager1->id,
            'title' => 'Engineering Daily Standup',
            'starts_at' => $now->copy()->subMinutes(20),
            'ends_at' => $now->copy()->addMinutes(40),
            'grace_period_minutes' => 5,
        ]);

        $liveCohort = Schedule::query()->create([
            'room_id' => $cohortLab->id,
            'host_id' => $manager2->id,
            'title' => 'Laravel 13 & Reverb Architecture',
            'starts_at' => $now->copy()->subMinutes(35),
            'ends_at' => $now->copy()->addMinutes(55),
            'grace_period_minutes' => 10,
        ]);

        $earlierReview = Schedule::query()->create([
            'room_id' => $studio->id,
            'host_id' => $admin->id,
            'title' => 'Morning Product Critique',
            'starts_at' => $now->copy()->subHours(3),
            'ends_at' => $now->copy()->subHours(2),
            'grace_period_minutes' => 5,
        ]);

        $upcomingBrief = Schedule::query()->create([
            'room_id' => $briefing->id,
            'host_id' => $admin->id,
            'title' => 'Weekly Operations Sync',
            'starts_at' => $now->copy()->addHours(2),
            'ends_at' => $now->copy()->addHours(3),
            'grace_period_minutes' => 5,
        ]);

        // Realistic Attendance Records
        $statuses = [
            AttendanceStatus::Present,
            AttendanceStatus::Present,
            AttendanceStatus::Late,
            AttendanceStatus::Excused,
            AttendanceStatus::Present,
            AttendanceStatus::Present,
            AttendanceStatus::Late,
            AttendanceStatus::Absent,
            AttendanceStatus::Present,
            AttendanceStatus::Present,
        ];

        foreach ($membersAndStudents as $index => $user) {
            $liveSchedule = $user->role === UserRole::Member ? $liveStandup : $liveCohort;
            $status = $statuses[$index];
            $lateMinutes = $status === AttendanceStatus::Late ? (8 + $index) : 0;

            Attendance::query()->create([
                'schedule_id' => $liveSchedule->id,
                'user_id' => $user->id,
                'joined_at' => $status === AttendanceStatus::Absent || $status === AttendanceStatus::Excused
                    ? null
                    : $liveSchedule->starts_at->copy()->addMinutes($lateMinutes > 0 ? $lateMinutes : 2),
                'left_at' => null,
                'duration_seconds' => $status === AttendanceStatus::Absent || $status === AttendanceStatus::Excused ? 0 : 1200,
                'status' => $status,
                'lateness_minutes' => $lateMinutes,
                'excuse_note' => $status === AttendanceStatus::Excused ? 'Approved medical appointment' : null,
            ]);

            Attendance::query()->create([
                'schedule_id' => $earlierReview->id,
                'user_id' => $user->id,
                'joined_at' => $earlierReview->starts_at->copy()->addMinutes($index % 4 === 0 ? 9 : 1),
                'left_at' => $earlierReview->ends_at->copy(),
                'duration_seconds' => $index % 4 === 0 ? 3060 : 3540,
                'status' => $index % 4 === 0 ? AttendanceStatus::Late : AttendanceStatus::Present,
                'lateness_minutes' => $index % 4 === 0 ? 9 : 0,
            ]);
        }

        // Google Drive Recording Metadata
        Recording::query()->create([
            'schedule_id' => $earlierReview->id,
            'room_id' => $studio->id,
            'title' => 'Morning Product Critique — Synced',
            'drive_file_id' => '1cirvoDriveRec001',
            'drive_url' => 'https://drive.google.com/file/d/1cirvoDriveRec001/view',
            'duration_seconds' => 3540,
            'status' => RecordingStatus::Synced,
        ]);

        Recording::query()->create([
            'schedule_id' => $liveCohort->id,
            'room_id' => $cohortLab->id,
            'title' => 'Laravel 13 & Reverb Architecture (Live)',
            'duration_seconds' => 0,
            'status' => RecordingStatus::Processing,
        ]);

        // Sample Room & Direct Messages
        Message::query()->create([
            'room_id' => $engineering->id,
            'sender_id' => $manager1->id,
            'body' => 'Morning team — standup notes are live in the room thread.',
        ]);

        Message::query()->create([
            'room_id' => $cohortLab->id,
            'sender_id' => $manager2->id,
            'body' => 'Welcome to Cohort Lab A! Attendance grace window is 10 minutes.',
        ]);

        Message::query()->create([
            'sender_id' => $admin->id,
            'receiver_id' => $manager1->id,
            'body' => 'Check the updated attendance report after standup.',
        ]);

        unset($upcomingBrief);
    }
}
