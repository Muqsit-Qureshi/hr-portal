<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\internships;

class Hr extends Authenticatable
{
    use Notifiable;

    protected $table = 'hr';

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'department',
        'profile_image',
        'address',
        'linkedin_url',
        'website',
        'status',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

   
    // public function internships()
    // {
    //     return $this->hasMany(Internships::class, 'hr_id');
    // }

    public function internships()
{
    return $this->hasMany(\App\Models\internships::class, 'hr_id');
}

}
