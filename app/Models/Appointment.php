<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $table = 'appointments';

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'department_id',
        'date',
        'status',
        'payment_status',
        'remark',
        'document',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function prescription()
    {
        return $this->hasOne(Prescription::class);
    }
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function prescriptionData()
    {
        return $this->hasOne(PrescriptionData::class);
    }

    public function allergies()
    {
        return $this->hasMany(Allergy::class);
    }

    public function adviseds()
    {
        return $this->hasMany(Advised::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function diagnosis()
    {
        return $this->hasMany(Diagnosis::class);
    }

    public function pastHistories()
    {
        return $this->hasMany(PastHistory::class);
    }

    public function physicalExamis()
    {
        return $this->hasMany(PhysicalExami::class);
    }

    public function procedures()
    {
        return $this->hasMany(Procedure::class);
    }

    public function clinicals()
    {
        return $this->hasMany(Clinical::class);
    }
    public function examinations()
    {
        return $this->hasMany(Examination::class);
    }

    public function investigations()
    {
        return $this->hasMany(Investigation::class);
    }

}
