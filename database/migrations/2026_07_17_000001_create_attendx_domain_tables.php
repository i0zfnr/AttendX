<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('roles')->insertOrIgnore([
            ['name' => 'administrator', 'description' => 'System Administrator with full access', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'lecturer', 'description' => 'Teaching Staff who manage classes and attendance', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'student', 'description' => 'Student who attends classes and marks attendance', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Schema::create('lecturers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('staff_id', 50)->unique();
            $table->string('nric', 50)->unique();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('phone', 20)->nullable();
            $table->string('department', 100)->nullable();
            $table->string('specialization', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'staff_id', 'nric', 'email']);
        });

        Schema::create('courses', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('code', 50)->unique();
            $table->text('description')->nullable();
            $table->integer('duration_years')->default(3);
            $table->timestamps();
            $table->softDeletes();
            $table->index('code');
        });

        Schema::create('semesters', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 20)->unique();
            $table->string('academic_year', 20);
            $table->unsignedTinyInteger('semester_number');
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['code', 'academic_year', 'is_active']);
        });

        Schema::create('classes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            $table->foreignId('semester_id')->constrained()->restrictOnDelete();
            $table->string('name', 100);
            $table->string('code', 50)->unique();
            $table->unsignedInteger('year');
            $table->string('section', 10)->nullable();
            $table->unsignedInteger('capacity')->default(30);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['course_id', 'semester_id', 'code']);
        });

        Schema::create('students', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->restrictOnDelete();
            $table->foreignId('semester_id')->constrained()->restrictOnDelete();
            $table->string('matric_number', 50)->unique();
            $table->string('nric', 50)->unique();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('phone', 20)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->text('address')->nullable();
            $table->string('emergency_contact', 100)->nullable();
            $table->string('emergency_phone', 20)->nullable();
            $table->date('enrollment_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'class_id', 'semester_id', 'matric_number', 'nric', 'email']);
        });

        Schema::create('subjects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('semester_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('code', 50)->unique();
            $table->text('description')->nullable();
            $table->decimal('credit_hours', 3, 1)->default(3.0);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['semester_id', 'code']);
        });

        Schema::create('lecturer_subjects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lecturer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['lecturer_id', 'subject_id', 'semester_id'], 'uk_lecturer_subject_semester');
        });

        Schema::create('class_subjects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lecturer_id')->constrained()->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['class_id', 'subject_id', 'semester_id'], 'uk_class_subject_semester');
            $table->index(['class_id', 'subject_id', 'semester_id', 'lecturer_id']);
        });

        Schema::create('enrollments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->date('enrollment_date');
            $table->enum('status', ['active', 'completed', 'dropped', 'suspended'])->default('active');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['student_id', 'class_id', 'semester_id'], 'uk_student_class_semester');
            $table->index(['student_id', 'class_id', 'semester_id', 'status']);
        });

        Schema::create('attendance_sessions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('class_subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lecturer_id')->constrained()->restrictOnDelete();
            $table->string('title')->nullable();
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->unsignedInteger('duration_minutes')->nullable();
            $table->enum('status', ['scheduled', 'open', 'closed', 'cancelled'])->default('scheduled');
            $table->text('qr_code')->nullable();
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['class_subject_id', 'lecturer_id', 'status', 'start_time', 'end_time']);
        });

        Schema::create('attendance_tokens', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('attendance_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('token', 100)->unique();
            $table->dateTime('expires_at');
            $table->dateTime('used_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            $table->unique(['attendance_session_id', 'student_id', 'token'], 'uk_session_student_token');
            $table->index(['attendance_session_id', 'student_id', 'expires_at', 'used_at']);
        });

        Schema::create('attendance_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('attendance_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('token_id')->nullable()->constrained('attendance_tokens')->nullOnDelete();
            $table->enum('status', ['present', 'late', 'absent', 'excused'])->default('absent');
            $table->dateTime('check_in_time')->nullable();
            $table->unsignedInteger('late_minutes')->default(0);
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->foreignId('marked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['student_id', 'attendance_session_id'], 'uk_student_session');
            $table->index(['attendance_session_id', 'student_id', 'token_id', 'status', 'check_in_time']);
        });

        Schema::create('excuse_letters', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('attendance_record_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_name');
            $table->unsignedInteger('file_size')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->text('reason');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('reviewer_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['attendance_record_id', 'student_id', 'status', 'reviewed_by']);
        });

        Schema::create('notifications', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->text('description')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['user_id', 'action', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('excuse_letters');
        Schema::dropIfExists('attendance_records');
        Schema::dropIfExists('attendance_tokens');
        Schema::dropIfExists('attendance_sessions');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('class_subjects');
        Schema::dropIfExists('lecturer_subjects');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('students');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('semesters');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('lecturers');
    }
};
