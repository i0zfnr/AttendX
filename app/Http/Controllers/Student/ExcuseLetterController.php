<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreExcuseLetterRequest;
use App\Models\AttendanceRecord;
use App\Models\ExcuseLetter;
use App\Services\ExcuseLetterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExcuseLetterController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student()->firstOrFail();

        return view('excuses.index', [
            'letters' => ExcuseLetter::with('attendanceRecord.attendanceSession.classSubject.subject')
                ->where('student_id', $student->id)
                ->latest()
                ->paginate(10),
            'attendanceRecords' => AttendanceRecord::with('attendanceSession.classSubject.subject')
                ->where('student_id', $student->id)
                ->whereIn('status', ['absent', 'late'])
                ->get(),
        ]);
    }

    public function store(StoreExcuseLetterRequest $request, ExcuseLetterService $service): RedirectResponse
    {
        $service->submit($request->user(), $request->validated(), $request->file('attachment'));

        return back()->with('status', 'Excuse letter submitted.');
    }
}
