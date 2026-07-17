<?php

namespace Database\Seeders;

use App\Models\AcademicClass;
use App\Models\ClassSubject;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lecturer;
use App\Models\Role;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $administratorRole = Role::firstOrCreate(
            ['name' => 'administrator'],
            ['description' => 'System Administrator with full access'],
        );
        $lecturerRole = Role::firstOrCreate(
            ['name' => 'lecturer'],
            ['description' => 'Teaching Staff who manage classes and attendance'],
        );
        $studentRole = Role::firstOrCreate(
            ['name' => 'student'],
            ['description' => 'Student who attends classes and marks attendance'],
        );

        $semester = Semester::firstOrCreate(
            ['code' => 'SEM1-2026'],
            [
                'name' => 'Semester 1',
                'academic_year' => '2026/2027',
                'semester_number' => 1,
                'start_date' => '2026-02-01',
                'end_date' => '2026-06-30',
                'is_active' => true,
            ],
        );

        $course = Course::firstOrCreate(
            ['code' => 'DIT'],
            [
                'name' => 'Diploma in Information Technology',
                'description' => 'Comprehensive IT program covering programming, networking, and database',
                'duration_years' => 3,
            ],
        );

        $class = AcademicClass::firstOrCreate(
            ['code' => 'DIT5A-2026'],
            [
                'course_id' => $course->id,
                'semester_id' => $semester->id,
                'name' => 'DIT5A',
                'year' => 5,
                'section' => 'A',
                'capacity' => 30,
            ],
        );

        $subject = Subject::firstOrCreate(
            ['code' => 'WEB101'],
            [
                'semester_id' => $semester->id,
                'name' => 'Web Programming',
                'description' => 'Introduction to web development using modern frameworks',
                'credit_hours' => 3.0,
            ],
        );

        $irfanUser = User::updateOrCreate(
            ['email' => 'irfan@student.attendx.local'],
            [
                'role_id' => $studentRole->id,
                'name' => 'Irfan',
                'nric' => null,
                'password' => Hash::make('030101011111'),
                'status' => 'active',
                'email_verified_at' => now(),
            ],
        );

        $hafizulUser = User::updateOrCreate(
            ['email' => 'hafizul@admin.attendx.local'],
            [
                'role_id' => $administratorRole->id,
                'name' => 'Hafizul',
                'nric' => '900305015555',
                'password' => Hash::make('Admin@12345'),
                'status' => 'active',
                'email_verified_at' => now(),
            ],
        );

        $izyaniUser = User::updateOrCreate(
            ['email' => 'izyani@lecturer.attendx.local'],
            [
                'role_id' => $lecturerRole->id,
                'name' => 'Puan Izyani',
                'nric' => null,
                'password' => Hash::make('Admin@12345'),
                'status' => 'active',
                'email_verified_at' => now(),
            ],
        );

        $student = Student::updateOrCreate(
            ['matric_number' => '23DIT00001'],
            [
                'user_id' => $irfanUser->id,
                'class_id' => $class->id,
                'semester_id' => $semester->id,
                'nric' => '030101011111',
                'full_name' => 'Irfan',
                'email' => 'irfan@student.attendx.local',
                'enrollment_date' => '2026-02-01',
            ],
        );

        $lecturer = Lecturer::updateOrCreate(
            ['staff_id' => 'STF00001'],
            [
                'user_id' => $izyaniUser->id,
                'nric' => '801212105555',
                'full_name' => 'Puan Izyani',
                'email' => 'izyani@lecturer.attendx.local',
                'department' => 'Information Technology',
                'specialization' => 'Web Programming',
            ],
        );

        $lecturer->subjects()->syncWithoutDetaching([
            $subject->id => ['semester_id' => $semester->id],
        ]);

        ClassSubject::firstOrCreate([
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'semester_id' => $semester->id,
        ], [
            'lecturer_id' => $lecturer->id,
        ]);

        Enrollment::firstOrCreate([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'semester_id' => $semester->id,
        ], [
            'enrollment_date' => '2026-02-01',
            'status' => 'active',
        ]);

        unset($hafizulUser);
    }
}
