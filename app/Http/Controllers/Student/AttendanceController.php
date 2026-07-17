<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\IssueAttendanceTokenRequest;
use App\Http\Requests\Student\StoreAttendanceRecordRequest;
use App\Models\AttendanceSession;
use App\Services\AttendanceTokenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class AttendanceController extends Controller
{
    public function scanner(): View
    {
        return view('student.attendance');
    }

    public function issue(IssueAttendanceTokenRequest $request, AttendanceTokenService $service): RedirectResponse
    {
        try {
            $session = AttendanceSession::findOrFail($request->integer('attendance_session_id'));
            $token = $service->issueForStudent($request->user(), $session);

            return redirect()->route('student.attendance.scanner')->with('issuedToken', $token->token);
        } catch (Throwable $exception) {
            return redirect()->route('student.attendance.scanner')->withErrors(['attendance' => $exception->getMessage()]);
        }
    }

    public function store(StoreAttendanceRecordRequest $request, AttendanceTokenService $service): RedirectResponse
    {
        try {
            $service->consume($request->user(), $request->string('token')->toString(), $request);

            return back()->with('status', 'Attendance recorded.');
        } catch (Throwable $exception) {
            return back()->withErrors(['attendance' => $exception->getMessage()]);
        }
    }
}
