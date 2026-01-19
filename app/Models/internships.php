<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class internships extends Model
{
    //

      protected $table = 'internships';


       protected $fillable = [
        	'id',
            'hr_id',
            'title',
            'description',
            'duration',
            'location',
            'stipend',
            'deadline',
            'skills_required',
            'status'
        ];

        protected $casts = [
         'deadline' => 'date',
        ];

        public function hr()
        {
            return $this->belongsTo(Hr::class, 'hr_id');
        }

         public function applications()
        {
            return $this->hasMany(Application::class, 'internship_id');
        }
}
