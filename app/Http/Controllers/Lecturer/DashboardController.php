<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\AttendanceSession;
use App\Models\ClassSubject;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $lecturer = $request->user()->lecturer()->firstOrFail();
        $classSubjects = ClassSubject::with('academicClass.course', 'subject')
            ->where('lecturer_id', $lecturer->id)
            ->latest()
            ->get();

        return view('dashboard.lecturer', [
            'classSubjects' => $classSubjects,
            'openSessions' => AttendanceSession::where('lecturer_id', $lecturer->id)
                ->where('status', 'open')
                ->with('classSubject.academicClass.course', 'classSubject.subject')
                ->latest()
                ->get(),
        ]);
    }
}
