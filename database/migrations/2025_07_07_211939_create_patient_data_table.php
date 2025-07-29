<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patient_data', function (Blueprint $table) {
            $table->id();
            $table->string('fullName');
            $table->integer('hospital_id')->nullable();
            $table->integer('created_by')->nullable();
            $table->date('dateOfBirth');
            $table->string('gender');
            $table->string('address');
            $table->string('phone');
            $table->string('email');
            $table->string('height')->nullable();
            $table->string('weight')->nullable();
            $table->string('bloodPressure')->nullable();
            $table->string('respiratoryRate')->nullable();
            $table->string('temperature')->nullable();
            $table->string('oxygenSaturation')->nullable();
            $table->text('allergies')->nullable();
            $table->text('chiefComplaint')->nullable();
            $table->text('historyOfIllness')->nullable();
            $table->text('physicalExamination')->nullable();
            $table->text('diagnosticTests')->nullable();
            $table->text('nurseDiagnostic')->nullable();
            $table->text('medication')->nullable();
            $table->text('treatmentPlans')->nullable();
            $table->text('progressNotes')->nullable();
            $table->text('dischargeInstructions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('patient_data');
    }
}
