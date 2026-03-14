<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;
use Storage;
use File;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\Appointment;
use App\Http\Controllers\SMSController;

class ManagerPatient extends Controller
{
    // public function index()
    // {
    //     $patients = Patient::all();
    //     return view('manager.patient.index', compact('patients'));
    // }

    public function index(Request $request)
    {
        $query = Patient::query();

        if ($request->has('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('patient_id', 'LIKE', "%{$search}%");
            });
        }

        // 📅 Date filter
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        } elseif (!$request->filled('search')) {
            $query->whereDate('created_at', Carbon::today());
        }

        $patients = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('manager.patient.index', compact('patients'));
    }

    public function create()
    {
        return view('manager.patient.create');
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
            // $fileImage->storeAs('patient/', $fileImageName);
            $fileImage->move(public_path('storage/patient'), $fileImageName);
            $data['document'] = $fileImageName;
        }


        $patient = Patient::create($data);
        $patient->patient_id = 'PAT-' . str_pad($patient->id, 5, '0', STR_PAD_LEFT);
        $patient->save();
        //         Mail::to('helptogethergroup2@gmail.com
// ')->send(new Appointment($data));
        // $smsTemplateId = env('NEW_SERVICE_TEMPLATE_ID');
        // $message = "Welcome to OPD Management, " . $data['mobile'] . "! Thank you for choosing Services.";
        // dd($smsTemplateId, $message, $data['mobile']);
        // SMSController::sendSms($smsTemplateId, $message, $data['mobile']);

        return redirect()->route('manager.patient')->with('success', 'Patient created successfully!');
    }

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('manager.patient.edit', compact('patient'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'document' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $patient = Patient::findOrFail($id);
        $data = $request->all();
        // If a new document is uploaded
        if ($request->hasFile('document')) {
            // Delete old document if it exists and it's not the default one
            if ($patient->document && $patient->document != 'default.webp') {
                $oldPath = public_path('storage/patient/' . $patient->document);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $fileImage = $request->file('document');

            $fileImageName = rand() . '.' . $fileImage->getClientOriginalName();

            $fileImage->storeAs('patient/', $fileImageName, 'public');

            $data['document'] = $fileImageName;
        }


        $patient->update($data);

        return redirect()->route('manager.patient')->with('success', 'Patient updated successfully');
    }

    function delete($id)
    {
        $patient = Patient::find($id);
        if ($patient->document && $patient->document != 'default.webp') {
            $filePath = public_path('storage/patient/' . $patient->document);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }
        $patient->delete();

    }
}
