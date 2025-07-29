<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PatientDataSavedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $patientData;

    public function __construct($patientData)
    {
        $this->patientData = $patientData;
    }

    public function build()
    {
        return $this->subject('Your Patient Record Was Successfully Saved')
                    ->view('emails.patient_data_saved');
    }
}
