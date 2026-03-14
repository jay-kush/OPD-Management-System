<?php

namespace App\Http\Controllers\Backend;
use App\Http\Controllers\Controller;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BackendIndexController extends Controller
{
    public function index()
    {
        $doctor = User::where('role_id', 2)->count();
        $manager = User::where('role_id', 3)->count();
        $appointments = Appointment::all();
        $doctorId = Auth::id();
        $totalAppointments = Appointment::where('doctor_id', $doctorId)->count();
        $pendingAppointments = Appointment::where('doctor_id', $doctorId)
            ->where('status', 'pending')
            ->count();
        $completedAppointments = Appointment::where('doctor_id', $doctorId)
            ->where('status', 'complete')
            ->count();
        $appointments = Appointment::all()->count();
        $patient = Patient::all()->count();

        if (Auth::user()->role_id == 1) {
            return view('admin.index', compact('doctor', 'manager', 'appointments', 'patient'));
        } elseif (Auth::user()->role_id == 2) {
            return view('doctor.index', compact('totalAppointments', 'pendingAppointments', 'completedAppointments'));
        } elseif (Auth::user()->role_id == 3) {
            return view('manager.index', compact('patient', 'appointments'));
        }
    }
}
