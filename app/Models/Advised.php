<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Advised extends Model
{
    use HasFactory;

    protected $table = 'adviseds';

    protected $fillable = [
        'appointment_id',
        'new_advised'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
