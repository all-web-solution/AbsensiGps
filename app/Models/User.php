<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nik',
        'name',
        'password',
        'role',
        'shift_id', // Wajib ada agar bisa menyimpan input dari form karyawan
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi ke data Shift (Setiap karyawan terikat pada satu jadwal shift)
     */
    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }
}
