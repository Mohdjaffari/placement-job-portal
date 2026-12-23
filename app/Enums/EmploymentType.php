<?php

namespace App\Enums;

enum EmploymentType: string
{
    case FullTime = 'full_time';
    case Internship = 'internship';
    case Contract = 'contract';
}