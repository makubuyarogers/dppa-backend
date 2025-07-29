<!DOCTYPE html>
<html>
<head>
    <title>Patient Data Saved</title>
</head>
<body>
    <p>Hello {{ $patientData->fullName }},</p>

    <p>Your health information has been successfully recorded at {{ $patientData->hospital->name }}.</p>

    <h4>Details:</h4>
    <ul>
    <li><strong>Date of Birth:</strong> {{ $patientData->dateOfBirth }}</li>
    <li><strong>Gender:</strong> {{ $patientData->gender }}</li>
    <li><strong>Phone:</strong> {{ $patientData->phone }}</li>
    <li><strong>Email:</strong> {{ $patientData->email }}</li>
    <li><strong>Address:</strong> {{ $patientData->address }}</li>
    <li><strong>Height:</strong> {{ $patientData->height ?? 'N/A' }}</li>
    <li><strong>Weight:</strong> {{ $patientData->weight ?? 'N/A' }}</li>
    <li><strong>Blood Pressure:</strong> {{ $patientData->bloodPressure ?? 'N/A' }}</li>
    <li><strong>Respiratory Rate:</strong> {{ $patientData->respiratoryRate ?? 'N/A' }}</li>
    <li><strong>Temperature:</strong> {{ $patientData->temperature ?? 'N/A' }}</li>
    <li><strong>Oxygen Saturation:</strong> {{ $patientData->oxygenSaturation ?? 'N/A' }}</li>
    <li><strong>Allergies:</strong> {{ $patientData->allergies ?? 'N/A' }}</li>
    <li><strong>Chief Complaint:</strong> {{ $patientData->chiefComplaint ?? 'N/A' }}</li>
    <li><strong>History of Illness:</strong> {{ $patientData->historyOfIllness ?? 'N/A' }}</li>
    <li><strong>Physical Examination:</strong> {{ $patientData->physicalExamination ?? 'N/A' }}</li>
    <li><strong>Diagnostic Tests:</strong> {{ $patientData->diagnosticTests ?? 'N/A' }}</li>
    <li><strong>Nurse Diagnosis:</strong> {{ $patientData->nurseDiagnostic ?? 'N/A' }}</li>
    <li><strong>Medication:</strong> {{ $patientData->medication ?? 'N/A' }}</li>
    <li><strong>Treatment Plans:</strong> {{ $patientData->treatmentPlans ?? 'N/A' }}</li>
    <li><strong>Progress Notes:</strong> {{ $patientData->progressNotes ?? 'N/A' }}</li>
    <li><strong>Discharge Instructions:</strong> {{ $patientData->dischargeInstructions ?? 'N/A' }}</li>
</ul>


    <p>If you have any questions or concerns, please contact our facility.</p>

    <p>Regards,<br>Hospital Team</p>
</body>
</html>
