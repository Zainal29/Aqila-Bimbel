<?php

namespace App\Enums;

enum DisputeStatus: string
{
    case Open = 'open';
    case ResolvedMentorWin = 'resolved_mentor_win';
    case ResolvedStudentWin = 'resolved_student_win';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Dalam Mediasi',
            self::ResolvedMentorWin => 'Selesai (Mentor Benar)',
            self::ResolvedStudentWin => 'Selesai (Siswa Benar)',
            self::Closed => 'Ditutup',
        };
    }
}
