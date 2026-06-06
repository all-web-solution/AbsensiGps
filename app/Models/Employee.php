<?php

namespace App\Models;

// PERHATIKAN: Jangan pakai "use Illuminate\Database\Eloquent\Model;"
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Employee extends Authenticatable
{
    use Notifiable;

    protected $table = 'employees';

    protected $fillable = [
        'nik',
        'name',
        'password',
        'shift_name',
        'shift_in',
        'shift_out',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
