<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Investigation extends Model
{
    use HasFactory;

    protected $table = 'investigations';

    protected $fillable = [
        'appointment_id',
        'new_investigation'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
