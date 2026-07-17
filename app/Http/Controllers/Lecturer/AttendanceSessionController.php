<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lecturer\StoreAttendanceSessionRequest;
use App\Models\AttendanceSession;
use App\Models\ClassSubject;
use App\Services\AttendanceSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceSessionController extends Controller
{
    public function index(Request $request): View
    {
        $lecturer = $request->user()->lecturer()->firstOrFail();

        return view('lecturer.attendance.index', [
            'sessions' => AttendanceSession::with('classSubject.academicClass.course', 'classSubject.subject')
                ->where('lecturer_id', $lecturer->id)
                ->latest()
                ->paginate(15),
            'classSubjects' => ClassSubject::with('academicClass.course', 'subject')
                ->where('lecturer_id', $lecturer->id)
                ->get(),
        ]);
    }

    public function store(StoreAttendanceSessionRequest $request, AttendanceSessionService $service): RedirectResponse
    {
        $classSubject = ClassSubject::findOrFail($request->integer('class_subject_id'));
        $session = $service->create($request->user(), $classSubject, $request->validated());

        return redirect()->route('lecturer.attendance.show', $session)->with('status', 'Attendance session opened.');
    }

    public function show(Request $request, AttendanceSession $attendanceSession): View
    {
        $lecturer = $request->user()->lecturer()->firstOrFail();
        abort_unless((int) $attendanceSession->lecturer_id === (int) $lecturer->id, 403);

        return view('lecturer.attendance.show', [
            'session' => $attendanceSession->load('classSubject.academicClass.course', 'classSubject.subject', 'records.student'),
            'qrPayload' => route('student.attendance.issue', ['attendance_session_id' => $attendanceSession->id]),
        ]);
    }

    public function close(Request $request, AttendanceSession $attendanceSession, AttendanceSessionService $service): RedirectResponse
    {
        $service->close($request->user(), $attendanceSession);

        return back()->with('status', 'Attendance session closed.');
    }
}
