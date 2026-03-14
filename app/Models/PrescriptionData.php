<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrescriptionData extends Model
{
    use HasFactory;

    protected $table = "prescription_data";

    protected $fillable = [
        'appointment_id',
        'drugs',
        'reaction',
        'intensity',
        'duration',
        'informed',
        'complaints',
        'illness',
        'past_history',
        'personal_history',
        'family_history',
        'disease',
        'relationship',
        'physical',
        'systemic',
        'investigation',
        'clinical_notes',
        'diagnosis',
        'stage',
        'type',
        'diagnosis_notes',
        'procedure',
        'other_procedure',
        'advised',
        'examination',
        'next_visit',
        'medicine_desc',
    ];

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
}
