<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

//Admin
use App\Http\Controllers\Backend\BackendIndexController;
use App\Http\Controllers\Backend\BackendLoginController;
use App\Http\Controllers\Backend\BackendProfileController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\ManagerController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Doctor\DoctorControll;
use App\Http\Controllers\Manager\ManagerPatient;
use App\Http\Controllers\Manager\ManagerAppointment;


Route::get('/doctorpdf', function () {
    return view('doctor.pdf-prescription');
});

Route::get('/patient-register', [HomeController::class, 'patientRegister']);
Route::post('/patient-register', [HomeController::class, 'store'])->name('patient.register');
Route::get('/success', [HomeController::class, 'success']);


/*===========Backend Routes ===========  */

//LoginPage===========--------------===========>>>>
Route::get('/', [BackendLoginController::class, 'login'])->name('login');
Route::post('/admin', [BackendLoginController::class, 'loginPost'])->name('login.post');
Route::get('admin/logout', [BackendLoginController::class, 'logout'])->name('adminLogout');



Route::get('/dashboard', [BackendIndexController::class, 'index'])->name('dashboard')->middleware('auth');

// Admin
Route::group(['middleware' => ['auth', 'role:1'], 'as' => 'admin.'], function () {

    Route::get('/admin/index', [BackendIndexController::class, 'index'])->name('dashboard');


    Route::get('/admin/profile', [BackendProfileController::class, 'index'])->name('profile');
    Route::patch('/admin/profile/{id}', [BackendProfileController::class, 'profileUpdate'])->name('profile.update');

    //Doctor
    Route::get('/doctor', [DoctorController::class, 'index'])->name('doctor.index');
    Route::get('/doctor/create', [DoctorController::class, 'create'])->name('doctor.create');
    Route::post('/doctor', [DoctorController::class, 'store'])->name('doctor.store');
    Route::get('/doctor/{id}/edit', [DoctorController::class, 'edit'])->name('doctor.edit');
    Route::patch('/doctor/{id}', [DoctorController::class, 'update'])->name('doctor.update');
    Route::get('/doctor/delete/{id}', [DoctorController::class, 'delete'])->name('doctor.delete');

    //Manager
    Route::get('/manager', [ManagerController::class, 'index'])->name('manager.index');
    Route::get('/manager/create', [ManagerController::class, 'create'])->name('manager.create');
    Route::post('/manager', [ManagerController::class, 'store'])->name('manager.store');
    Route::get('/manager/{id}/edit', [ManagerController::class, 'edit'])->name('manager.edit');
    Route::patch('/manager/{id}', [ManagerController::class, 'update'])->name('manager.update');
    Route::get('/manager/delete/{id}', [ManagerController::class, 'delete'])->name('manager.delete');

    //Department===================================>>-===============>>
    Route::get('/admin/department', [DepartmentController::class, 'index'])->name('department');
    Route::get('/admin/department/create', [DepartmentController::class, 'create'])->name('department.create');
    Route::post('/admin/department/store', [DepartmentController::class, 'store'])->name('department.store');
    Route::get('/admin/department/{id}/edit', [DepartmentController::class, 'edit'])->name('department.edit');
    Route::patch('/admin/department/{id}', [DepartmentController::class, 'update'])->name('department.update');
    Route::get('/admin/department/delete/{id}', [DepartmentController::class, 'delete']);

    //Patient===================================>>-===============>>
    Route::get('/admin/patient', [PatientController::class, 'index'])->name('patient');
    Route::get('/admin/patient/create', [PatientController::class, 'create'])->name('patient.create');
    Route::post('/admin/patient/store', [PatientController::class, 'store'])->name('patient.store');
    Route::get('/admin/patient/{id}/edit', [PatientController::class, 'edit'])->name('patient.edit');
    Route::patch('/admin/patient/{id}', [PatientController::class, 'update'])->name('patient.update');
    Route::get('/admin/patient/delete/{id}', [PatientController::class, 'delete']);

    //Appointment===================================>>-===============>>
    Route::get('/admin/appointment', [AppointmentController::class, 'index'])->name('appointment');
    Route::get('/admin/appointment/create', [AppointmentController::class, 'create'])->name('appointment.create');
    Route::post('/admin/appointment/store', [AppointmentController::class, 'store'])->name('appointment.store');
    Route::get('/admin/appointment/{id}/edit', [AppointmentController::class, 'edit'])->name('appointment.edit');
    Route::patch('/admin/appointment/{id}', [AppointmentController::class, 'update'])->name('appointment.update');
    Route::get('/admin/appointment/delete/{id}', [AppointmentController::class, 'delete']);
    Route::get('/admin/appointment/{id}/download-documents', [AppointmentController::class, 'downloadImages'])->name('appointment.downloadDocuments');

    Route::get('/admin/appointment/{id}/invoice', [AppointmentController::class, 'downloadInvoice'])->name('appointment.downloadInvoice');


});


// Doctor Routes
Route::group(['middleware' => ['auth', 'role:2'], 'as' => 'doctor.'], function () {

    Route::get('/doctor/index', [BackendIndexController::class, 'index'])->name('dashboard');

    Route::get('/doctor/appointment', [DoctorControll::class, 'list'])->name('appointment');
    // Route::get('/doctor/appointments', [DoctorControll::class, 'list'])->name('appointment');

    Route::get('/doctor/appointment-history', [DoctorControll::class, 'viewPatientHistory'])->name('appointment-history');
    Route::get('/doctor/appointment/delete/{id}', [AppointmentController::class, 'delete']);
    Route::get('/doctor/appointment/{id}/download-documents', [AppointmentController::class, 'downloadImages'])->name('appointment.downloadDocuments');
    Route::get('/doctor/appointment/{id}', [DoctorControll::class, 'viewAppointment'])->name('appointment.show');
    Route::get('/autocomplete-medicine', [DoctorControll::class, 'autocompleteMedicine'])->name('autocomplete.medicine');
    Route::post('/patient/statusToggle/{id}', [DoctorControll::class, 'statusToggle'])->name('statusToggle');
    Route::post('/patient/statusToggle1/{id}', [DoctorControll::class, 'statusToggle1'])->name('statusToggle1');

    Route::post('/doctor/prescribe/{id}', [DoctorControll::class, 'prescribe'])->name('prescribe');
    Route::get('/doctor/prescription/{id}', [DoctorControll::class, 'prescriePdf'])->name('prescription');
    // Route::post('/doctor/new-medicine', [DoctorControll::class, 'newMedicine'])->name('new-medicine');

    Route::post('/doctor/new-medicine', [DoctorControll::class, 'storeMedicine'])->name('new-medicine');
    Route::get('/get-medicines', [DoctorControll::class, 'getMedicines']);
    Route::delete('/medicines/{id}', [DoctorControll::class, 'destroyMedicine'])->name('medicines.destroy');

    // Route::post('/doctor/new-complaint', [DoctorControll::class, 'storeComplaint'])->name('new-complaint');
    // Route::get('/get-complaints', [DoctorControll::class, 'getComplaints']);
    // Route::get('/complaints/{id}', [DoctorControll::class, 'destroyComplaint'])->name('complaints.destroy');
    Route::get('/complaint/{type}', [DoctorControll::class, 'getComplaint']);
    Route::post('/complaint', [DoctorControll::class, 'storeComplaint'])->name('new-complaint');
    Route::delete('/complaint/{id}', [DoctorControll::class, 'destroyComplaint']);

    Route::get('/favorites/{type}', [DoctorControll::class, 'getFavorites']);
    Route::post('/favorites', [DoctorControll::class, 'storeFavorite'])->name('new-history');
    Route::delete('/history/{id}', [DoctorControll::class, 'destroyHistory']);

    Route::get('/physical/{type}', [DoctorControll::class, 'getPhysical']);
    Route::post('/physical', [DoctorControll::class, 'storePhysical'])->name('new-physical');
    Route::delete('/physical/{id}', [DoctorControll::class, 'destroyPhysical']);

    // Investigation
    Route::post('/doctor/new-investigation', [DoctorControll::class, 'storeInvestigation'])->name('new-investigation');
    Route::get('/get-investigations', [DoctorControll::class, 'getInvestigations']);
    Route::delete('/investigations/{id}', [DoctorControll::class, 'destroyInvestigation'])->name('investigations.destroy');


    Route::get('/procedure/{type}', [DoctorControll::class, 'getProcedure']);
    Route::post('/procedure', [DoctorControll::class, 'storeProcedure'])->name('new-procedure');
    Route::delete('/procedure/{id}', [DoctorControll::class, 'destroyProcedure']);

    Route::get('/diagnosis/{type}', [DoctorControll::class, 'getDiagnosis']);
    Route::delete('/diagnosis/{id}', [DoctorControll::class, 'destroyDiagnosis']);
    Route::post('/diagnosis', [DoctorControll::class, 'storeDiagnosis'])->name('new-diagnosis');

    Route::get('/allergy/{type}', [DoctorControll::class, 'getAllergy']);
    Route::post('/allergy', [DoctorControll::class, 'storeAllergy'])->name('new-allergy');
    Route::delete('/allergy/{id}', [DoctorControll::class, 'destroyAllergy']);

    Route::post('/doctor/new-advised', [DoctorControll::class, 'storeAdviced'])->name('new-advised');
    Route::get('/get-adviseds', [DoctorControll::class, 'getAdviced']);
    Route::get('/adviseds/{id}', [DoctorControll::class, 'destroyAdviced'])->name('adviseds.destroy');

    Route::post('/doctor/new-clinical', [DoctorControll::class, 'storeClinical'])->name('new-clinical');
    Route::get('/get-clinicals', [DoctorControll::class, 'getClinical']);
    Route::get('/clinicals/{id}', [DoctorControll::class, 'destroyClinical'])->name('clinicals.destroy');

    Route::post('/doctor/new-examination', [DoctorControll::class, 'storeExamination'])->name('new-examination');
    Route::get('/get-examinations', [DoctorControll::class, 'getExamination']);
    Route::get('/examinations/{id}', [DoctorControll::class, 'destroyExamination'])->name('examinations.destroy');


});


// Manager Routes
Route::group(['middleware' => ['auth', 'role:3'], 'as' => 'manager.'], function () {

    Route::get('/manager/index', [BackendIndexController::class, 'index'])->name('dashboard');

    //Patient===================================>>-===============>>
    Route::get('/manager/patient', [ManagerPatient::class, 'index'])->name('patient');
    Route::get('/manager/patient/create', [ManagerPatient::class, 'create'])->name('patient.create');
    Route::post('/manager/patient/store', [ManagerPatient::class, 'store'])->name('patient.store');
    Route::get('/manager/patient/{id}/edit', [ManagerPatient::class, 'edit'])->name('patient.edit');
    Route::patch('/manager/patient/{id}', [ManagerPatient::class, 'update'])->name('patient.update');
    Route::get('/manager/patient/delete/{id}', [ManagerPatient::class, 'delete']);

    //Appointment===================================>>-===============>>
    Route::get('/manager/appointment', [ManagerAppointment::class, 'index'])->name('appointment');
    Route::get('/manager/appointment/create', [ManagerAppointment::class, 'create'])->name('appointment.create');
    Route::post('/manager/appointment/store', [ManagerAppointment::class, 'store'])->name('appointment.store');
    Route::get('/manager/appointment/{id}/edit', [ManagerAppointment::class, 'edit'])->name('appointment.edit');
    Route::patch('/manager/appointment/{id}', [ManagerAppointment::class, 'update'])->name('appointment.update');
    Route::get('/manager/appointment/delete/{id}', [ManagerAppointment::class, 'delete']);
    Route::get('/manager/appointment/{id}/download-documents', [ManagerAppointment::class, 'downloadImages'])->name('appointment.downloadDocuments');

});
