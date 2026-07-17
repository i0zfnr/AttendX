<?php

namespace App\Services;

use App\Enums\AttendanceSessionStatus;
use App\Models\AttendanceSession;
use App\Models\ClassSubject;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;

class AttendanceSessionService
{
    public function create(User $user, ClassSubject $classSubject, array $data): AttendanceSession
    {
        $lecturer = $user->lecturer()->firstOrFail();

        if ((int) $classSubject->lecturer_id !== (int) $lecturer->id) {
            throw new AuthorizationException('Lecturers may only manage assigned classes.');
        }

        return AttendanceSession::create([
            'class_subject_id' => $classSubject->id,
            'lecturer_id' => $lecturer->id,
            'title' => $data['title'],
            'status' => AttendanceSessionStatus::Open,
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'duration_minutes' => now()->parse($data['start_time'])->diffInMinutes($data['end_time']),
            'location' => $data['location'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);
    }

    public function close(User $user, AttendanceSession $session): AttendanceSession
    {
        $lecturer = $user->lecturer()->firstOrFail();

        if ((int) $session->lecturer_id !== (int) $lecturer->id) {
            throw new AuthorizationException('Lecturers may only manage assigned classes.');
        }

        $session->update([
            'status' => AttendanceSessionStatus::Closed,
            'end_time' => now(),
        ]);

        return $session;
    }
}
