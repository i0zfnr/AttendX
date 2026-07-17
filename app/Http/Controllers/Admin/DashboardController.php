<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicClass;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard.admin', [
            'totalUsers' => User::count(),
            'totalClasses' => AcademicClass::count(),
            'openSessions' => AttendanceSession::where('status', 'open')->count(),
            'attendanceRecords' => AttendanceRecord::count(),
        ]);
    }
}
