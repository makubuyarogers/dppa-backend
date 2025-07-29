<?php

namespace App\Http\Controllers;

use App\Models\ConsentForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ConsentFormController extends Controller
{
    /**
     * Display a listing of the consent forms.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = auth()->user();
        $userHospitalId = $user->hospital_id;

        if ($user->role->name === 'Admin' || $user->role->name === 'Doctor') {
            $consentForms = ConsentForm::with('user')
                ->select('id', 'user_id', 'file_path', 'status', 'created_at')
                ->get();
        } else {
            $consentForms = ConsentForm::where('user_id', $user->id)
                ->orWhereHas('user', function ($query) use ($userHospitalId) {
                    $query->where('hospital_id', $userHospitalId);
                })
                ->with('user')
                ->select('id', 'user_id', 'file_path', 'status', 'created_at')
                ->get();
        }

        return view('back-end.consent-forms.index', compact('consentForms'));
    }

    /**
     * Show the form for creating a new consent form.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Not needed since dashboard uses a modal for uploads
        return redirect()->route('dashboard');
    }

    /**
     * Store a newly created consent form in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        // Validation rules
        $rules = [
            'consent_form' => 'required|file|mimes:pdf|max:10000', // Max 10MB
        ];

        // Admins and Doctors must provide a user_id
        if ($user->role->name === 'Admin' || $user->role->name === 'Doctor') {
            $rules['user_id'] = 'required|exists:users,id';
        } else {
            $request->merge(['user_id' => $user->id]); // Set user_id for Patients
        }

        $request->validate($rules);

        DB::beginTransaction();
        try {
            // Store the file
            $file = $request->file('consent_form');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('consent_forms', $fileName, 'public');

            // Create the consent form
            ConsentForm::create([
                'user_id' => $request->user_id,
                'file_path' => $filePath,
                'status' => 'Approved',
            ]);

            DB::commit();
            return redirect()->route('dashboard')->with('success', 'Consent form uploaded successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('dashboard')->with('error', 'Failed to upload consent form: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified consent form.
     *
     * @param  \App\Models\ConsentForm  $consentForm
     * @return \Illuminate\Http\Response
     */
    public function show(ConsentForm $consentForm)
    {
        return view('back-end.consent-forms.show', compact('consentForm'));
    }

    /**
     * Show the form for editing the specified consent form.
     *
     * @param  \App\Models\ConsentForm  $consentForm
     * @return \Illuminate\Http\Response
     */
    public function edit(ConsentForm $consentForm)
    {
        if (auth()->user()->role->name !== 'Admin' && auth()->user()->role->name !== 'Doctor') {
            return redirect()->route('dashboard')->with('error', 'Unauthorized action.');
        }
        return view('back-end.consent-forms.edit', compact('consentForm'));
    }

    /**
     * Update the specified consent form in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ConsentForm  $consentForm
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ConsentForm $consentForm)
    {
        if (auth()->user()->role->name !== 'Admin' && auth()->user()->role->name !== 'Doctor') {
            return redirect()->route('dashboard')->with('error', 'Unauthorized action.');
        }

        $request->validate([
            'status' => 'required|in:Pending,Approved,Rejected',
        ]);

        DB::beginTransaction();
        try {
            $consentForm->update([
                'status' => $request->status,
            ]);
            DB::commit();
            return redirect()->route('dashboard')->with('success', 'Consent form status updated successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('dashboard')->with('error', 'Failed to update consent form: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified consent form from storage.
     *
     * @param  \App\Models\ConsentForm  $consentForm
     * @return \Illuminate\Http\Response
     */
    public function destroy(ConsentForm $consentForm)
    {
        if (auth()->user()->role->name !== 'Admin' && auth()->user()->role->name !== 'Doctor') {
            return redirect()->route('dashboard')->with('error', 'Unauthorized action.');
        }

        DB::beginTransaction();
        try {
            // Delete the file from storage
            Storage::disk('public')->delete($consentForm->file_path);
            // Delete the consent form record
            $consentForm->delete();
            DB::commit();
            return redirect()->route('dashboard')->with('success', 'Consent form deleted successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('dashboard')->with('error', 'Failed to delete consent form: ' . $e->getMessage());
        }
    }

    /**
     * Download the specified consent form.
     *
     * @param  \App\Models\ConsentForm  $consentForm
     * @return \Illuminate\Http\Response
     */
    public function download(Request $request, $consentFormId)
{
    \Log::info('Download method called', [
        'consentForm_id' => $consentFormId,
        'request_url' => $request->fullUrl(),
        'request_input' => $request->all(),
    ]);

    $consentForm = ConsentForm::findOrFail($consentFormId);

    \Log::info('ConsentForm resolved', [
        'consentForm_id' => $consentForm->id,
        'file_path' => $consentForm->file_path,
    ]);

    if (!Storage::disk('public')->exists($consentForm->file_path)) {
        \Log::error('File not found', ['file_path' => $consentForm->file_path]);
        return redirect()->route('dashboard')->with('error', 'File not found.');
    }

    return Storage::disk('public')->download($consentForm->file_path, basename($consentForm->file_path));
}

}