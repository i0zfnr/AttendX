<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\AttendanceToken;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class AttendanceTokenService
{
    public function issueForStudent(User $student, AttendanceSession $session): AttendanceToken
    {
        $studentProfile = $student->student()->firstOrFail();

        if (! $session->isOpen()) {
            throw new RuntimeException('Attendance session is closed.');
        }

        $isEnrolled = $session->classSubject->academicClass
            ->students()
            ->whereKey($studentProfile->id)
            ->exists();

        if (! $isEnrolled) {
            throw new AuthorizationException('Students may only attend enrolled classes.');
        }

        if ($session->records()->where('student_id', $studentProfile->id)->exists()) {
            throw new RuntimeException('Attendance has already been recorded for this session.');
        }

        return AttendanceToken::create([
            'attendance_session_id' => $session->id,
            'student_id' => $studentProfile->id,
            'token' => Str::random(64),
            'expires_at' => now()->addMinutes((int) config('attendx.attendance_token_ttl_minutes', 2)),
            'ip_address' => request()->ip(),
            'user_agent' => (string) request()->userAgent(),
        ]);
    }

    public function consume(User $student, string $tokenValue, Request $request): AttendanceRecord
    {
        return DB::transaction(function () use ($student, $tokenValue, $request): AttendanceRecord {
            $studentProfile = $student->student()->firstOrFail();
            $token = AttendanceToken::where('token', $tokenValue)->lockForUpdate()->first();

            if (! $token) {
                throw (new ModelNotFoundException())->setModel(AttendanceToken::class);
            }

            if ((int) $token->student_id !== (int) $studentProfile->id || ! $token->isUsable()) {
                throw new RuntimeException('Attendance token is invalid or expired.');
            }

            $session = $token->attendanceSession()->lockForUpdate()->firstOrFail();

            if (! $session->isOpen()) {
                throw new RuntimeException('Attendance session is closed.');
            }

            $record = AttendanceRecord::create([
                'attendance_session_id' => $session->id,
                'student_id' => $studentProfile->id,
                'token_id' => $token->id,
                'status' => now()->greaterThan($session->start_time->copy()->addMinutes(15)) ? 'late' : 'present',
                'check_in_time' => now(),
                'late_minutes' => max(0, (int) $session->start_time->diffInMinutes(now(), false)),
                'ip_address' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
            ]);

            $token->update(['used_at' => now()]);

            return $record;
        });
    }
}
