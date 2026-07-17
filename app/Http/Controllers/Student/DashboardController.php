<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AcademicClass;
use App\Services\AttendancePercentageService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, AttendancePercentageService $percentageService): View
    {
        $student = $request->user()->student()->firstOrFail();
        $classes = AcademicClass::with('course', 'semester')
            ->whereKey($student->class_id)
            ->get()
            ->map(fn (AcademicClass $class) => [
                'class' => $class,
                'percentage' => $percentageService->forStudentInClass($request->user(), $class),
            ]);

        return view('dashboard.student', ['classes' => $classes]);
    }
}
