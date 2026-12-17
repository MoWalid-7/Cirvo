<?php

declare(strict_types=1);

use App\Http\Middleware\EnsureCanManage;
use App\Livewire\Admin\AttendanceReports;
use App\Livewire\Admin\DashboardOverview;
use App\Livewire\Admin\ManageMembers;
use App\Livewire\Admin\ManageRooms;
use App\Livewire\Admin\ManageSchedules;
use App\Livewire\Admin\Recordings;
use App\Livewire\DashboardHome;
use App\Livewire\Member\MyAttendance;
use App\Livewire\Member\MySchedules;
use App\Livewire\Member\MySessions;
use App\Livewire\Messages;
use App\Livewire\RoomView;
use App\Livewire\Settings;
use App\Livewire\VirtualOffice;
use App\Livewire\VirtualOffice\OfficeStage;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('dashboard', DashboardHome::class)->name('dashboard');
    Route::get('office', OfficeStage::class)->name('office');
    Route::get('office/rooms', VirtualOffice::class)->name('office.rooms');
    Route::get('rooms/{room:slug}', RoomView::class)->name('rooms.show');
    Route::get('messages', Messages::class)->name('messages');
    Route::get('workspace/settings', Settings::class)->name('cirvo.settings');

    Route::get('my/schedules', MySchedules::class)->name('my.schedules');
    Route::get('my/sessions', MySessions::class)->name('my.sessions');
    Route::get('my/attendance', MyAttendance::class)->name('my.attendance');

    Route::middleware(EnsureCanManage::class)->group(function (): void {
        Route::get('admin/overview', DashboardOverview::class)->name('admin.overview');
        Route::get('manage/rooms', ManageRooms::class)->name('manage.rooms');
        Route::get('manage/members', ManageMembers::class)->name('manage.members');
        Route::get('manage/schedules', ManageSchedules::class)->name('manage.schedules');
        Route::get('reports/attendance', AttendanceReports::class)->name('reports.attendance');
        Route::get('recordings', Recordings::class)->name('manage.recordings');
    });
});

require __DIR__.'/auth.php';
require __DIR__.'/settings.php';
