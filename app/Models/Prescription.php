<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $table = 'prescriptions';

    protected $fillable = [
        'patient_id',
        'appointment_id',
        'doctor_id',
        'medicine',
        'instructions',
        'schedule',
        'days',
        'route',
        'prescription_data_id',
    ];


    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function data()
    {
        return $this->belongsTo(PrescriptionData::class, 'prescription_data_id');
    }
}
