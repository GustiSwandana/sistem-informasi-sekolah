<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentGrade extends Model
{
    protected $fillable = [
        'student_id',
        'subject_id',
        'academic_year',
        'semester',
        'knowledge_score',
        'skill_score',
        'attitude',
        'notes',
    ];

    protected $casts = [
        'semester' => 'integer',
        'knowledge_score' => 'integer',
        'skill_score' => 'integer',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
