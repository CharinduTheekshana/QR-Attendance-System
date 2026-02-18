<?php

namespace App\Models;

use App\Models\Lecture;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'lecture_id',
        'scanned_at',
        'student_name',
        'lecture_title',
        'lecture_date',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
        'lecture_date' => 'date',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function lecture(): BelongsTo
    {
        return $this->belongsTo(Lecture::class);
    }
}
