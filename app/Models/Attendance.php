<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendances';

    protected $fillable = [
        'user_id', // Menggunakan user_id sesuai skema database baru
        'date',
        'time_in',
        'time_out',
        'latitude_in',
        'longitude_in',
        'latitude_out',
        'longitude_out',
        'image_in',
        'image_out',
        'is_mock_location',
        'late_minutes',
        'status',
    ];

    /**
     * Relasi balik ke data User (Setiap data absensi dimiliki oleh satu User/Karyawan)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
