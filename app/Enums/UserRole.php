<?php

namespace App\Enums;

enum UserRole: string
{
    case Administrator = 'administrator';
    case Lecturer = 'lecturer';
    case Student = 'student';
}
