<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clinical extends Model
{
    use HasFactory;

    protected $table = 'clinicals';

    protected $fillable = [
        'appointment_id',
        'new_clinical'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
