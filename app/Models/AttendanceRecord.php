<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttendanceRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'attendance_session_id',
        'student_id',
        'token_id',
        'status',
        'check_in_time',
        'late_minutes',
        'ip_address',
        'user_agent',
        'marked_by',
        'notes',
    ];

    protected function casts(): array
    {
        return ['check_in_time' => 'datetime'];
    }

    public function attendanceSession(): BelongsTo
    {
        return $this->belongsTo(AttendanceSession::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function token(): BelongsTo
    {
        return $this->belongsTo(AttendanceToken::class, 'token_id');
    }
}
