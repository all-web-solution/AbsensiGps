<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $table = 'shifts';

    protected $fillable = [
        'name',
        'time_in',
        'time_out',
    ];

    /**
     * Relasi ke data User (Satu shift bisa dipakai oleh banyak karyawan/user)
     */
    public function users()
    {
        return $this->hasMany(User::class, 'shift_id');
    }
}
