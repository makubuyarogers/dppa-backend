<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PatientData;
use App\Models\Hospital;
use Illuminate\Support\Facades\Auth;
use App\Mail\PatientDataSavedMail;
use Illuminate\Support\Facades\Mail;

class PatientDataController extends Controller
{
    public function __construct()
    {
        // Restrict index and show to authenticated users
        $this->middleware('auth')->only(['index', 'show']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fullName' => 'required|string|max:255',
            'hospital_id' => 'required|integer|exists:hospitals,id',
            'dateOfBirth' => 'required|date',
            'gender' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|email',
            'height' => 'nullable|string',
            'weight' => 'nullable|string',
            'bloodPressure' => 'nullable|string',
            'respiratoryRate' => 'nullable|string',
            'temperature' => 'nullable|string',
            'oxygenSaturation' => 'nullable|string',
            'allergies' => 'nullable|string',
            'chiefComplaint' => 'nullable|string',
            'historyOfIllness' => 'nullable|string',
            'physicalExamination' => 'nullable|string',
            'diagnosticTests' => 'nullable|string',
            'nurseDiagnostic' => 'nullable|string',
            'medication' => 'nullable|string',
            'treatmentPlans' => 'nullable|string',
            'progressNotes' => 'nullable|string',
            'dischargeInstructions' => 'nullable|string',
        ]);

        // Automatically set created_by to the authenticated user's ID
        $data['created_by'] = Auth::id();

        $patientData = PatientData::create($data);

        // Load hospital relationship for the response
        $patientData->load('hospital');

        // Send email to the patient
        Mail::to($patientData->email)->send(new PatientDataSavedMail($patientData));

        return response()->json([
            'message' => 'Patient data saved successfully.',
            'data' => $patientData
        ], 201);
    }

    public function index()
    {
        // Fetch patient data based on user role
        $query = PatientData::with('hospital');

        // Non-admins can only see records they created
        if (Auth::user()->role->name !== 'Admin') {
            $query->where('created_by', Auth::id());
        }

        $patientData = $query->get();
        return response()->json($patientData);
    }

    public function show($id)
    {
        // Fetch patient data with hospital relationship
        $data = PatientData::with('hospital')->find($id);

        if (!$data) {
            return response()->json(['message' => 'Not found'], 404);
        }

        // Non-admins can only view records they created
        if (Auth::user()->role->name !== 'Admin' && $data->created_by !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized: You can only view records you created'], 403);
        }

        return response()->json($data);
    }
}