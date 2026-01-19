<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    //

      protected $fillable = [
        'student_id',
        'internship_id',
        'status',
        'cover_letter',
    ];

    // public function internship()
    // {
    //     return $this->belongsTo(internships::class);
    // }

    // public function student()
    // {
    //     return $this->belongsTo(students::class);
    // }

      public function internship()
    {
        // ✅ Use full namespace and your lowercase class name
        return $this->belongsTo(\App\Models\internships::class, 'internship_id');
    }

    public function student()
    {
        return $this->belongsTo(\App\Models\students::class, 'student_id');
    }
}
