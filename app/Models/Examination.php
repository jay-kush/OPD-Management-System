<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Examination extends Model
{
    use HasFactory;

    protected $table = 'examinations';

    protected $fillable = [
        'appointment_id',
        'examination'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
