<?php

namespace App\Http\Controllers;

use App\Models\ConsentForm;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with consent forms.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = auth()->user();
        $userHospitalId = $user->hospital_id;

        // Fetch consent forms based on user role
        if ($user->role->name === 'Admin') {
            $consentForms = ConsentForm::with('user')
                ->select('id', 'user_id', 'file_path', 'status', 'created_at')
                ->get();
            $users = User::with(['role', 'hospital'])->get();
        } else {
            $consentForms = ConsentForm::where('user_id', $user->id)
                ->orWhereHas('user', function ($query) use ($userHospitalId) {
                    $query->where('hospital_id', $userHospitalId);
                })
                ->with('user')
                ->select('id', 'user_id', 'file_path', 'status', 'created_at')
                ->get();
            $users = User::where('hospital_id', $userHospitalId)
                ->with(['role', 'hospital'])
                ->get();
        }

        return view('dashboard', compact('consentForms', 'users'));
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