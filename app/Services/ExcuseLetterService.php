<?php

namespace App\Services;

use App\Models\ExcuseLetter;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ExcuseLetterService
{
    public function submit(User $student, array $data, ?UploadedFile $attachment): ExcuseLetter
    {
        $studentProfile = $student->student()->firstOrFail();
        $path = $attachment?->store('excuse-letters', 'public');

        return ExcuseLetter::create([
            'attendance_record_id' => $data['attendance_record_id'],
            'student_id' => $studentProfile->id,
            'file_path' => $path ?? '',
            'file_name' => $attachment?->getClientOriginalName() ?? '',
            'file_size' => $attachment?->getSize(),
            'mime_type' => $attachment?->getMimeType(),
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);
    }

    public function review(ExcuseLetter $letter, User $reviewer, string $status, ?string $note): ExcuseLetter
    {
        $letter->update([
            'status' => $status,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
            'reviewer_notes' => $note,
        ]);

        return $letter;
    }
}
