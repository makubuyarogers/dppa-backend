<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Display the homepage.
     *
     * @return \Illuminate\Http\Response
     */
    public function submitConsentForm()
    {
        // Placeholder for consent form submission logic
        return view('submit-consent'); // Assumes a submit-consent.blade.php view
    }

    /**
     * Download the consent form as a PDF.
     *
     * @return \Illuminate\Http\Response
     */
    public function downloadConsentForm()
    {
        $data = [
            'contact_email' => 'bkayondo@gmail.com',
            'contact_phone' => '+256 775 392161',
            'contact_address' => 'Namugongo',
            'current_year' => '2025',
            'print_date' => Carbon::now('Africa/Nairobi')->format('jS F Y h:i A'),
        ];

        $pdf = Pdf::loadView('consent-form', $data);
        return $pdf->download('DPPace_Consent_Form_' . Carbon::now('Africa/Nairobi')->format('Ymd_His') . '.pdf');
    }

    /**
     * Download the app (APK for Android, redirect for iOS).
     *
     * @param  string  $platform
     * @return \Illuminate\Http\Response
     */
    public function downloadApp($platform)
    {
        if ($platform === 'android') {
            $filePath = public_path('dppace-app.apk');
            if (file_exists($filePath)) {
                return response()->download($filePath, 'DPPace.apk', [
                    'Content-Type' => 'application/vnd.android.package-archive',
                    'Content-Disposition' => 'attachment; filename="DPPace.apk"',
                ]);
            } else {
                return redirect()->route('home')->with('error', 'APK file not found.');
            }
        } elseif ($platform === 'ios') {
            return redirect()->away('https://www.apple.com/app-store/');
        } else {
            return redirect()->route('home')->with('error', 'Invalid platform specified.');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}