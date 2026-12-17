<?php

declare(strict_types=1);

use App\Enums\PresenceStatus;
use App\Enums\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default(UserRole::Member->value)->after('email');
            $table->string('presence_status')->default(PresenceStatus::Offline->value)->after('role');
            $table->foreignId('current_room_id')->nullable()->after('presence_status')->constrained('rooms')->nullOnDelete();
            $table->string('timezone', 64)->default('UTC')->after('current_room_id');

            $table->index(['role', 'presence_status']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('current_room_id');
            $table->dropIndex(['role', 'presence_status']);
            $table->dropColumn(['role', 'presence_status', 'timezone']);
        });
    }
};
