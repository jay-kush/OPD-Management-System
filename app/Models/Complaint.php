<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $table = 'complaints';

    // protected $fillable = [
    //     'appointment_id',
    //     'new_complaint'
    // ];

    protected $fillable = [
        'appointment_id',
        'type',
        'value',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
