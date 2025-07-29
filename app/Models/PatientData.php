<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientData extends Model
{
    use HasFactory;

    protected $fillable = [
        'fullName',
        'hospital_id',
        'created_by',
        'dateOfBirth',
        'gender',
        'address',
        'phone',
        'email',
        'height',
        'weight',
        'bloodPressure',
        'respiratoryRate',
        'temperature',
        'oxygenSaturation',
        'allergies',
        'chiefComplaint',
        'historyOfIllness',
        'physicalExamination',
        'diagnosticTests',
        'nurseDiagnostic',
        'medication',
        'treatmentPlans',
        'progressNotes',
        'dischargeInstructions'
    ];

    /**
     * Get the hospital that the patient data belongs to.
     */
    public function hospital()
    {
        return $this->belongsTo(Hospital::class, 'hospital_id');
    }

    /**
     * Get the user who created the patient data.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}