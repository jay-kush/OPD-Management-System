<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PastHistory extends Model
{
    use HasFactory;

    protected $table = 'past_histories';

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
