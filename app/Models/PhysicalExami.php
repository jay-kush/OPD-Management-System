<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhysicalExami extends Model
{
    use HasFactory;

    protected $table = 'physical_examis';

    protected $fillable = [
        'appointment_id',
        'type',
        'value'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
