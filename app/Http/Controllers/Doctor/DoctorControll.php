<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Advised;
use App\Models\Allergy;
use App\Models\Clinical;
use App\Models\Complaint;
use App\Models\Diagnosis;
use App\Models\Examination;
use App\Models\Medicine;
use App\Models\PastHistory;
use App\Models\Patient;
use App\Models\PhysicalExami;
use App\Models\PrescriptionData;
use App\Models\Procedure;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\Investigation;
use App\Models\Department;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class DoctorControll extends Controller
{

    // public function list(Request $request)
    // {
    //     $query = Appointment::where('doctor_id', Auth::id())->where('status', 'pending');

    //     if ($request->has('search')) {
    //         $search = $request->input('search');

    //         $query->whereHas('patient', function ($q) use ($search) {
    //             $q->where('name', 'LIKE', "%{$search}%")
    //                 ->orWhere('patient_id', 'LIKE', "%{$search}%");
    //         });
    //     }

    //     $appointments = $query->paginate(10);

    //     return view('doctor.appointment.index', compact('appointments'));
    // }

    public function list(Request $request)
    {
        $query = Appointment::with(['patient', 'department'])
            ->where('doctor_id', Auth::id())
            ->where('status', 'pending');

        // 🔍 Merge Patient Name + Patient ID
        if ($request->filled('search')) {
            $query->whereHas('patient', function ($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('patient_id', 'LIKE', '%' . $request->search . '%');
            });
        }

        // 🔍 Filter by Department
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // 🔍 Filter by Date
        if ($request->filled('date_from')) {
            $query->whereDate('date', $request->date_from);
        }

        if (
            !$request->filled('search') &&
            !$request->filled('department_id') &&
            !$request->filled('date_from')
        ) {
            $query->whereDate('date', today());
        }

        // Sort latest first
        $appointments = $query->orderBy('created_at', 'desc')->paginate(10);

        // Load departments for dropdown
        $departments = Department::all();

        return view('doctor.appointment.index', compact('appointments', 'departments'));
    }


    public function viewAppointment($id)
    {
        // $appointment = Appointment::with(['patient', 'prescriptions.data'])->findOrFail($id);
        $appointment = Appointment::with(['patient', 'prescriptionData', 'prescriptions'])->findOrFail($id);
        $patient = $appointment->patient;
        $prescriptions = $appointment->prescriptions;

        return view('doctor.patients.show', compact('appointment', 'patient', 'prescriptions'));
    }

    public function statusToggle(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,complete'
        ]);

        $appointent = Appointment::findOrFail($id);
        $appointent->update(['status' => $request->status]);

        return redirect('doctor/appointment')->with('success', 'Appointent status updated successfully.');
    }

    public function statusToggle1(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,complete'
        ]);

        $appointent = Appointment::findOrFail($id);
        $appointent->update(['status' => $request->status]);

        return redirect('doctor/appointment-history')->with('success', 'Appointent status updated successfully.');
    }

    public function viewPatientHistory(Request $request)
    {
        $query = Appointment::with(['patient', 'department'])
            ->where('doctor_id', Auth::id())
            ->where('status', 'complete');

        // 🔍 Merge Patient Name + Patient ID
        if ($request->filled('search')) {
            $query->whereHas('patient', function ($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('patient_id', 'LIKE', '%' . $request->search . '%');
            });
        }

        // 🔍 Filter by Department
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // 🔍 Filter by Date
        if ($request->filled('date_from')) {
            $query->whereDate('date', $request->date_from);
        }

        // Order by latest completed
        $appointments = $query->orderBy('created_at', 'desc')->paginate(10);

        // Needed for department filter dropdown
        $departments = Department::all();

        return view('doctor.appointment.history', compact('appointments', 'departments'));
    }

    public function prescribe(Request $request, $id)
    {
        // Validation
        $request->validate([
            'medicine' => 'nullable|array',
            'medicine.*' => 'nullable|string',

            'schedule' => 'nullable|array',
            'schedule.*' => 'nullable|string',

            'instructions' => 'nullable|array',
            'instructions.*' => 'nullable|string',

            'days' => 'nullable|array',
            'days.*' => 'nullable|string',

            'route' => 'nullable|array',
            'route.*' => 'nullable|string',

            // Prescription Data
            'examination' => 'nullable|string',
            'next_visit' => 'nullable|string',
            'drugs' => 'nullable|string',
            'reaction' => 'nullable|string',
            'intensity' => 'nullable|string',
            'duration' => 'nullable|string',
            'informed' => 'nullable|string',
            'complaints' => 'nullable|string',
            'illness' => 'nullable|string',
            'past_history' => 'nullable|string',
            'personal_history' => 'nullable|string',
            'family_history' => 'nullable|string',
            'disease' => 'nullable|string',
            'relationship' => 'nullable|string',
            'physical' => 'nullable|string',
            'systemic' => 'nullable|string',
            'investigation' => 'nullable|string',
            'clinical_notes' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'stage' => 'nullable|string',
            'type' => 'nullable|string',
            'diagnosis_notes' => 'nullable|string',
            'procedure' => 'nullable|string',
            'other_procedure' => 'nullable|string',
            'advised' => 'nullable|string',
            'medicine_desc' => 'nullable|string',
        ]);

        $appointment = Appointment::findOrFail($id);

        // Save/Update prescription_data
        $prescriptionData = PrescriptionData::updateOrCreate(
            ['appointment_id' => $appointment->id],
            $request->only([
                'drugs',
                'reaction',
                'intensity',
                'duration',
                'informed',
                'complaints',
                'illness',
                'past_history',
                'personal_history',
                'family_history',
                'disease',
                'relationship',
                'physical',
                'systemic',
                'investigation',
                'clinical_notes',
                'diagnosis',
                'stage',
                'type',
                'diagnosis_notes',
                'procedure',
                'other_procedure',
                'advised',
                'examination',
                'next_visit',
                'medicine_desc'
            ])
        );

        // ==============================
        // PRESCRIPTION LOGIC (INDEX BASED)
        // ==============================

        $old = Prescription::where('appointment_id', $appointment->id)->get()->values(); // indexed collection

        $meds = $request->medicine ?? [];

        foreach ($meds as $index => $medicine) {

            $hasOld = isset($old[$index]); // old row exists?

            if (empty($medicine)) {
                // medicine empty → delete old row
                if ($hasOld) {
                    $old[$index]->delete();
                }
                continue;
            }

            if ($hasOld) {
                // UPDATE old prescription row
                $old[$index]->update([
                    'medicine' => $medicine,
                    'instructions' => $request->instructions[$index] ?? null,
                    'schedule' => $request->schedule[$index] ?? null,
                    'days' => $request->days[$index] ?? null,
                    'route' => $request->route[$index] ?? null,
                ]);
            } else {
                // CREATE new prescription row
                Prescription::create([
                    'appointment_id' => $appointment->id,
                    'doctor_id' => auth()->id(),
                    'patient_id' => $appointment->patient_id,
                    'medicine' => $medicine,
                    'instructions' => $request->instructions[$index] ?? null,
                    'schedule' => $request->schedule[$index] ?? null,
                    'days' => $request->days[$index] ?? null,
                    'route' => $request->route[$index] ?? null,
                    'prescription_data_id' => $prescriptionData->id,
                ]);
            }
        }

        return back()->with('success', 'Prescription updated successfully.');
    }



    public function autocompleteMedicine(Request $request)
    {
        $search = $request->get('query');

        $medicines = DB::table('prescriptions')
            ->select('medicine')
            ->where('medicine', 'LIKE', "%{$search}%")
            ->groupBy('medicine')
            ->limit(10)
            ->pluck('medicine');

        return response()->json($medicines);
    }

    public function prescriePdf($id, Request $request)
    {

        $appointment = Appointment::with(['prescriptionData', 'prescriptions'])->findOrFail($id);
        $prescriptions = $appointment->prescriptions;

        $userEmail = auth()->user()->email;
        $signPath = public_path('assets/admin/images/sign.png');
        $signBase64 = base64_encode(file_get_contents($signPath));

        $pdf = Pdf::loadView('doctor.pdf-prescription1', compact('prescriptions', 'appointment', 'userEmail', 'signBase64'))->setPaper('A4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => true,
                'isRemoteEnabled' => true,
            ]);


        if ($request->has('view')) {
            return $pdf->stream('doctor-prescription-' . $id . '.pdf');
        }

        return $pdf->download('doctor-prescription-' . $id . '.pdf');
    }

    // public function newMedicine(Request $request)
    // {
    //     $request->validate([
    //         //
    //     ]);

    //     $data = $request->all();


    //     Medicine::create($data);

    //     return back()->with('success', 'Add New Medicine successfully.');
    // }

    // public function getMedicines()
    // {
    //     $medicines = Medicine::select('new_medicine')->get();

    //     return response()->json($medicines);
    // }

    public function storeMedicine(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|integer|exists:appointments,id',
            'new_medicine' => 'required|string|max:255',
            'new_schedule' => 'nullable|string|max:255',
            'new_instruction' => 'nullable|string|max:255',
            'new_day' => 'nullable|string|max:255',
            'new_route' => 'nullable|string|max:255',
        ]);

        $medicine = Medicine::create([
            'appointment_id' => $request->appointment_id,
            'new_medicine' => $request->new_medicine,
            'new_schedule' => $request->new_schedule,
            'new_instruction' => $request->new_instruction,
            'new_day' => $request->new_day,
            'new_route' => $request->new_route,
        ]);

        // Return JSON if AJAX
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'medicine' => $medicine
            ]);
        }

        return back()->with('success', 'New Medicine added successfully.');
    }

    public function getMedicines()
    {
        // Return id + value for checkbox list
        return Medicine::select('id', 'new_medicine', 'new_schedule', 'new_instruction', 'new_day', 'new_route')->get();
    }

    public function destroyMedicine($id)
    {
        $medicine = Medicine::find($id);

        if (!$medicine) {
            return response()->json([
                'success' => false,
                'message' => 'Medicine not found.'
            ], 404);
        }

        $medicine->delete();

        return response()->json([
            'success' => true,
            'message' => 'Medicine deleted successfully.'
        ]);
    }
    // public function storeComplaint(Request $request)
    // {
    //     $request->validate([
    //         'appointment_id' => 'required|integer|exists:appointments,id',
    //         'new_complaint' => 'required|string|max:255',
    //     ]);

    //     $complaint = Complaint::create([
    //         'appointment_id' => $request->appointment_id,
    //         'new_complaint' => $request->new_complaint,
    //     ]);

    //     if ($request->ajax()) {
    //         return response()->json([
    //             'success' => true,
    //             'complaint' => $complaint
    //         ]);
    //     }

    //     return back()->with('success', 'New Complaint added successfully.');
    // }

    // public function getComplaints()
    // {

    //     return Complaint::select('id', 'new_complaint')->get();
    // }

    // public function destroyComplaint($id)
    // {
    //     $complaint = Complaint::find($id);

    //     if (!$complaint) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Complaint not found.'
    //         ], 404);
    //     }

    //     $complaint->delete();

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Complaint deleted successfully.'
    //     ]);
    // }


    public function getComplaint($type)
    {
        return Complaint::where('type', $type)->get();
    }

    // Store new complaint
    public function storeComplaint(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|integer|exists:appointments,id',
            'type' => 'required|string',
            'value' => 'required|string',
        ]);

        $complaint = Complaint::create($request->only('appointment_id', 'type', 'value'));

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'history' => $complaint,
                'message' => 'New Complaint added successfully.'
            ]);
        }

        return back()->with('success', 'New Complaint added successfully.');
    }

    // Delete complaint
    public function destroyComplaint($id)
    {
        $complaint = Complaint::find($id);

        if (!$complaint) {
            return response()->json([
                'success' => false,
                'message' => 'Complaint not found.'
            ], 404);
        }

        $complaint->delete();

        return response()->json([
            'success' => true,
            'message' => 'Complaint deleted successfully.'
        ]);
    }



    public function storeInvestigation(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|integer|exists:appointments,id',
            'new_investigation' => 'required|string|max:255',
        ]);

        $investigation = Investigation::create([
            'appointment_id' => $request->appointment_id,
            'new_investigation' => $request->new_investigation,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'investigation' => $investigation
            ]);
        }

        return back()->with('success', 'New Investigation added successfully.');
    }

    public function getInvestigations()
    {
        return Investigation::select('id', 'new_investigation')->get();
    }

    public function destroyInvestigation($id)
    {
        $investigation = Investigation::find($id);

        if (!$investigation) {
            return response()->json([
                'success' => false,
                'message' => 'Investigation not found.'
            ], 404);
        }

        $investigation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Investigation deleted successfully.'
        ]);
    }

    public function storeAdviced(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|integer|exists:appointments,id',
            'new_advised' => 'required|string|max:255',
        ]);

        $advised = Advised::create([
            'appointment_id' => $request->appointment_id,
            'new_advised' => $request->new_advised,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'complaint' => $advised
            ]);
        }

        return back()->with('success', 'New Advised added successfully.');
    }

    public function getAdviced()
    {

        return Advised::select('id', 'new_advised')->get();
    }


    public function destroyAdviced($id)
    {
        $advised = Advised::find($id);

        if (!$advised) {
            return response()->json([
                'success' => false,
                'message' => 'Advised not found.'
            ], 404);
        }

        $advised->delete();

        return response()->json([
            'success' => true,
            'message' => 'Advised deleted successfully.'
        ]);
    }

    public function storeClinical(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|integer|exists:appointments,id',
            'new_clinical' => 'required|string|max:255',
        ]);

        $complaint = Clinical::create([
            'appointment_id' => $request->appointment_id,
            'new_clinical' => $request->new_clinical,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'complaint' => $complaint
            ]);
        }

        return back()->with('success', 'New Clinical added successfully.');
    }

    public function getClinical()
    {

        return Clinical::select('id', 'new_clinical')->get();
    }

    public function destroyClinical($id)
    {
        $clinical = Clinical::find($id);

        if (!$clinical) {
            return response()->json([
                'success' => false,
                'message' => 'Clinical not found.'
            ], 404);
        }

        $clinical->delete();

        return response()->json([
            'success' => true,
            'message' => 'Clinical deleted successfully.'
        ]);
    }

    public function storeExamination(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|integer|exists:appointments,id',
            'examination' => 'required|string|max:255',
        ]);

        $examination = Examination::create([
            'appointment_id' => $request->appointment_id,
            'examination' => $request->examination,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'complaint' => $examination
            ]);
        }

        return back()->with('success', 'New Examination added successfully.');
    }

    public function getExamination()
    {

        return Examination::select('id', 'examination')->get();
    }

    public function destroyExamination($id)
    {
        $examination = Examination::find($id);

        if (!$examination) {
            return response()->json([
                'success' => false,
                'message' => 'Examination not found.'
            ], 404);
        }

        $examination->delete();

        return response()->json([
            'success' => true,
            'message' => 'Examination deleted successfully.'
        ]);
    }

    public function getFavorites($type)
    {
        return PastHistory::where('type', $type)->get();
    }

    // Add new favorite
    public function storeFavorite(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|integer|exists:appointments,id',
            'type' => 'required|string',
            'value' => 'required|string',
        ]);

        $history = PastHistory::create($request->only('appointment_id', 'type', 'value'));

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'history' => $history,
                'message' => 'New PastHistory added successfully.'
            ]);
        }

        return back()->with('success', 'New PastHistory added successfully.');
    }

    public function destroyHistory($id)
    {
        $history = PastHistory::find($id);

        if (!$history) {
            return response()->json([
                'success' => false,
                'message' => 'PastHistory not found.'
            ], 404);
        }

        $history->delete();

        return response()->json([
            'success' => true,
            'message' => 'PastHistory deleted successfully.'
        ]);
    }

    public function getPhysical($type)
    {
        return PhysicalExami::where('type', $type)->get();
    }

    // Add new favorite
    public function storePhysical(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|integer|exists:appointments,id',
            'type' => 'required|string',
            'value' => 'required|string',
        ]);

        $physicalExami = PhysicalExami::create($request->only('appointment_id', 'type', 'value'));

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'history' => $physicalExami,
                'message' => 'New Physical Examination added successfully.'
            ]);
        }

        return back()->with('success', 'New Examination added successfully.');
    }

    public function destroyPhysical($id)
    {
        $physicalExami = PhysicalExami::find($id);

        if (!$physicalExami) {
            return response()->json([
                'success' => false,
                'message' => 'Physical Examination not found.'
            ], 404);
        }

        $physicalExami->delete();

        return response()->json([
            'success' => true,
            'message' => 'Physical Examination deleted successfully.'
        ]);
    }

    public function getProcedure($type)
    {
        return Procedure::where('type', $type)->get();
    }

    // Add new favorite
    public function storeProcedure(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|integer|exists:appointments,id',
            'type' => 'required|string',
            'value' => 'required|string',
        ]);

        $procedure = Procedure::create($request->only('appointment_id', 'type', 'value'));

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'allergy' => $procedure,
                'message' => 'New Allergy added successfully.'
            ]);
        }

        return back()->with('success', 'New Procedure added successfully.');
    }

    public function destroyProcedure($id)
    {
        $procedure = Procedure::find($id);

        if (!$procedure) {
            return response()->json([
                'success' => false,
                'message' => 'Procedure not found.'
            ], 404);
        }

        $procedure->delete();

        return response()->json([
            'success' => true,
            'message' => 'Procedure deleted successfully.'
        ]);
    }

    public function getDiagnosis($type)
    {
        return Diagnosis::where('type', $type)->get();
    }

    // Add new favorite
    public function storeDiagnosis(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|integer|exists:appointments,id',
            'type' => 'required|string',
            'value' => 'required|string',
        ]);

        $diagnosis = Diagnosis::create($request->only('appointment_id', 'type', 'value'));

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'allergy' => $diagnosis,
                'message' => 'New Allergy added successfully.'
            ]);
        }

        return back()->with('success', 'New Diagnosis added successfully.');
    }

    public function destroyDiagnosis($id)
    {
        $diagnosis = Diagnosis::find($id);

        if (!$diagnosis) {
            return response()->json([
                'success' => false,
                'message' => 'Diagnosis not found.'
            ], 404);
        }

        $diagnosis->delete();

        return response()->json([
            'success' => true,
            'message' => 'Diagnosis deleted successfully.'
        ]);
    }

    public function getAllergy($type)
    {
        return Allergy::where('type', $type)->get();
    }

    // Add new favorite
    public function storeAllergy(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|integer|exists:appointments,id',
            'type' => 'required|string',
            'value' => 'required|string',
        ]);

        $allergy = Allergy::create($request->only('appointment_id', 'type', 'value'));

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'allergy' => $allergy,
                'message' => 'New Allergy added successfully.'
            ]);
        }

        return back()->with('success', 'New Allergy added successfully.');
    }

    public function destroyAllergy($id)
    {
        $allergy = Allergy::find($id);

        if (!$allergy) {
            return response()->json([
                'success' => false,
                'message' => 'Allergy not found.'
            ], 404);
        }

        $allergy->delete();

        return response()->json([
            'success' => true,
            'message' => 'Allergy deleted successfully.'
        ]);
    }

}
