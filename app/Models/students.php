<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class students extends Authenticatable
{
    use Notifiable;

    protected $table = 'students';

     protected $fillable = [
        	'id',
            'name',
            'email',
            'mobile',
            'qualification',
            'passing_year',
            'college_name',
            'dob',
            'gender',
            'skills',
            'resume',
            'profile_image',
            'address',	
            'linkedin_url',
            'website',
            'password',
            'status'
        ];

        protected $hidden = [
            'password',
        ];
}
