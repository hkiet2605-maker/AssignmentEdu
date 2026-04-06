<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = ['assignment_id', 'student_id', 'file_path', 'file_name', 'grade', 'feedback', 'submitted_at'];
    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }


    public function isLate()
    {
        return $this->created_at->gt($this->assignment->deadline);
    }
}