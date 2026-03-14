<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use File;
use ZipArchive;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\SMSController;

class ManagerAppointment extends Controller
{

    // public function index(Request $request)
    // {
    //     $query = Appointment::query();

    //     if ($request->has('search')) {
    //         $search = $request->input('search');

    //         $query->whereHas('patient', function ($q) use ($search) {
    //             $q->where('name', 'LIKE', "%{$search}%")
    //                 ->orWhere('patient_id', 'LIKE', "%{$search}%");
    //         });
    //     }

    //     $appointments = $query->orderBy('created_at', 'desc')->paginate(10);

    //     return view('manager.appointment.index', compact('appointments'));
    // }

    public function index(Request $request)
    {
        $query = Appointment::query()->with(['patient', 'doctor', 'department']);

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

        // Sort newest first
        $appointments = $query->orderBy('created_at', 'desc')->paginate(10);

        // Load departments for filter dropdown
        $departments = Department::all();

        return view('manager.appointment.index', compact('appointments', 'departments'));
    }

    public function create()
    {
        $doctors = User::where('role_id', 2)->get();
        $patients = Patient::orderBy('created_at', 'desc')->get();
        $departments = Department::all();
        return view('manager.appointment.create', compact('doctors', 'patients', 'departments'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'document.*' => 'mimes:jpg,jpeg,png,pdf',
        ]);

        $data = $request->all();

        $documentPaths = [];

        if ($request->hasFile('document')) {
            foreach ($request->file('document') as $file) {
                $fileName = time() . '_' . rand() . '.' . $file->getClientOriginalExtension();
                // $file->storeAs('appointment/', $fileName, 'public');
                $file->move(public_path('storage/appointment'), $fileName);
                $documentPaths[] = $fileName;
            }

            // Store as JSON
            $data['document'] = json_encode($documentPaths);
        }

        $dateTime = \Carbon\Carbon::parse($data['date']);
        $date = $dateTime->format('d M Y');
        $time = $dateTime->format('h:i A');

        $patient = Patient::findOrFail($data['patient_id']);
        $doctor = User::findOrFail($data['doctor_id']);
        $mobile = $patient->mobile;
        // dd($patient->email);
        $smsTemplateId = env('WELCOME_TEMPLATE_ID');
        $message = "Hi {$patient->name}, welcome to Jyraj Clinic! Your first appointment is confirmed for {$date} at {$time}. "
            . "If you have any questions or need to reschedule, feel free to call us at 9407618500."
            . "We’re glad to have you with us and look forward to meeting you!"
            . "— Team Jyraj Clinic, Developed By Help Together Group";

        SMSController::sendSms($smsTemplateId, $message, $mobile);


        $mobile1 = $doctor->mobile;
        $doctorTemplateId = env('DOCTOR_TEMPLATE_ID');
        $message = "Dear Doctor, This is to confirm your appointment with patient {$patient->name}. "
            . "— Team Jyraj Clinic, Developed By Help Together Group";

        SMSController::sendSms($doctorTemplateId, $message, $mobile1);

        // if (!empty($doctor->email)) {
        //     Mail::to($doctor->email)->send(new \App\Mail\Appointment($data, $patient, $doctor));
        // }

        // if (!empty($patient->email)) {
        //     Mail::to($patient->email)->send(new \App\Mail\Appointment($data, $patient, $doctor));
        // }

        Appointment::create($data);

        return redirect()->route('manager.appointment')->with('success', 'Appointment created successfully!');
    }

    public function downloadImages($id)
    {
        $appointment = DB::table('appointments')->where('id', $id)->first();

        if (!$appointment || empty($appointment->document)) {
            return response()->json(['error' => 'No images found'], 404);
        }

        $images = json_decode($appointment->document, true);
        if (!is_array($images)) {
            return response()->json(['error' => 'Document is not a valid JSON array'], 400);
        }
        // dd($images);
        $files = [];

        foreach ($images as $image) {
            $filePath = public_path("storage/appointment/{$image}");

            if (file_exists($filePath)) {
                $files[] = $filePath;
            }
        }

        if (empty($files)) {
            return response()->json(['error' => 'No valid images found'], 404);
        }

        $zipFileName = "images_{$id}.zip";
        $zipPath = public_path("storage/appointment/{$zipFileName}");

        if (!file_exists(public_path("storage/appointment"))) {
            mkdir(public_path("storage/appointment"), 0777, true);
        }

        $zip = new ZipArchive;
        // dd($zipPath);

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($files as $file) {
                $zip->addFile($file, basename($file));
            }
            $zip->close();
        } else {
            return response()->json(['error' => 'Failed to create ZIP file'], 500);
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);

    }


    public function edit($id)
    {
        $doctors = User::where('role_id', 2)->get();
        $patients = Patient::orderBy('created_at', 'desc')->get();
        $departments = Department::all();
        $appointment = Appointment::findOrFail($id);
        return view('manager.appointment.edit', compact('appointment', 'doctors', 'patients', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'document.*' => 'nullable|mimes:jpg,jpeg,png,pdf',
        ]);

        $appointment = Appointment::findOrFail($id);
        $data = $request->all();
        // If a new document is uploaded
        // if ($request->hasFile('document')) {
        //     if ($appointment->document && $appointment->document != 'default.webp') {
        //         $oldPath = public_path('storage/appointment/' . $appointment->document);
        //         if (File::exists($oldPath)) {
        //             File::delete($oldPath);
        //         }
        //     }

        //     $fileImage = $request->file('document');

        //     $fileImageName = rand() . '.' . $fileImage->getClientOriginalName();

        //     $fileImage->storeAs('appointment/', $fileImageName, 'public');

        //     $data['document'] = $fileImageName;
        // }
        $existingDocuments = $appointment->document ? json_decode($appointment->document, true) : [];

        // Handle new uploaded documents
        if ($request->hasFile('document')) {
            foreach ($request->file('document') as $file) {
                $fileName = time() . '_' . rand() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('appointment/', $fileName);
                $existingDocuments[] = $fileName;
            }
        }

        $data['document'] = json_encode($existingDocuments);


        $appointment->update($data);

        return redirect()->route('manager.appointment')->with('success', 'Appointment updated successfully');
    }

    function delete($id)
    {
        $appointment = Appointment::find($id);
        if ($appointment->document && $appointment->document != 'default.webp') {
            $filePath = public_path('storage/appointment/' . $appointment->document);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }
        $appointment->delete();

    }

    public function downloadInvoice($id)
    {
        $appointment = Appointment::with(['patient', 'doctor', 'department'])->findOrFail($id);

        $pdf = Pdf::loadView('manager.appointment.invoice', compact('appointment'));

        return $pdf->download('appointment-invoice-' . $appointment->id . '.pdf');
    }
}
