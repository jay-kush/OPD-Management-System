<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function patientRegister()
    {
        $doctors = User::where('role_id', 2)->get();
        return view('patient-register', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            //
        ]);

        $data = $request->all();

        if ($request->hasFile('document')) {
            $fileImage = $request->file('document');
            $fileImageName = rand() . '.' . $fileImage->getClientOriginalName();
            $fileImage->move(public_path('storage/patient'), $fileImageName);
            $data['document'] = 'storage/patient/' . $fileImageName;
        }

        $patient = Patient::create($data);
        $patient->patient_id = 'JYRC-' . str_pad($patient->id, 5, '0', STR_PAD_LEFT);
        $patient->save();

        // Patient::create($data);
        return redirect('/success')->with('success', 'Patient created successfully!');
    }

    public function success()
    {
        return view('success');
    }
}
