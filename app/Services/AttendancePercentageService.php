<?php

namespace App\Services;

use App\Models\AcademicClass;
use App\Models\User;

class AttendancePercentageService
{
    public function forStudentInClass(User $student, AcademicClass $class): float
    {
        $studentProfile = $student->student()->firstOrFail();
        $sessionIds = \App\Models\AttendanceSession::whereHas(
            'classSubject',
            fn ($query) => $query->where('class_id', $class->id),
        )->pluck('id');
        $totalSessions = $sessionIds->count();

        if ($totalSessions === 0) {
            return 0.0;
        }

        $attended = $studentProfile->attendanceRecords()
            ->whereIn('attendance_session_id', $sessionIds)
            ->whereIn('status', ['present', 'late', 'excused'])
            ->count();

        return round(($attended / $totalSessions) * 100, 2);
    }
}
