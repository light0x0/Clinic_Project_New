<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\HealthTipsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('homepage');
});

// Books Routes
Route::get('/books', [BookController::class, 'index'])->name('books.index');

// Admin Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/patients', [AdminController::class, 'patients'])->name('admin.patients');
    Route::post('/admin/patients', [AdminController::class, 'storePatient'])->name('admin.patients.store');
    Route::put('/admin/patients/{id}', [AdminController::class, 'updatePatient'])->name('admin.patients.update');
    Route::delete('/admin/patients/{id}', [AdminController::class, 'deletePatient'])->name('admin.patients.delete');
    Route::get('/admin/doctors', [AdminController::class, 'doctors'])->name('admin.doctors');
    Route::post('/admin/doctors', [AdminController::class, 'storeDoctor'])->name('admin.doctors.store');
    Route::put('/admin/doctors/{id}', [AdminController::class, 'updateDoctor'])->name('admin.doctors.update');
    Route::delete('/admin/doctors/{id}', [AdminController::class, 'deleteDoctor'])->name('admin.doctors.delete');
    Route::get('/admin/appointments', [AdminController::class, 'appointments'])->name('admin.appointments');
    Route::post('/admin/appointments', [AdminController::class, 'storeAppointment'])->name('admin.appointments.store');
    Route::put('/admin/appointments/{id}', [AdminController::class, 'updateAppointment'])->name('admin.appointments.update');
    Route::delete('/admin/appointments/{id}', [AdminController::class, 'deleteAppointment'])->name('admin.appointments.delete');
    Route::get('/admin/medicines', [AdminController::class, 'medicines'])->name('admin.medicines');
    Route::post('/admin/medicines', [AdminController::class, 'storeMedicine'])->name('admin.medicines.store');
    Route::put('/admin/medicines/{id}', [AdminController::class, 'updateMedicine'])->name('admin.medicines.update');
    Route::delete('/admin/medicines/{id}', [AdminController::class, 'deleteMedicine'])->name('admin.medicines.delete');

    // Export routes
    Route::get('/admin/export/patient-history-pdf/{id}', [AdminController::class, 'exportPatientHistoryPdf'])->name('admin.export.patient-history-pdf');
    Route::get('/admin/export/all-patients-pdf', [AdminController::class, 'exportAllPatientsPdf'])->name('admin.export.all-patients-pdf');
    Route::get('/admin/export/appointments-pdf', [AdminController::class, 'exportAppointmentsPdf'])->name('admin.export.appointments-pdf');
    Route::get('/admin/export/revenue-pdf', [AdminController::class, 'exportRevenuePdf'])->name('admin.export.revenue-pdf');
    Route::get('/admin/export/medicines-pdf', [AdminController::class, 'exportMedicinesPdf'])->name('admin.export.medicines-pdf');
    Route::get('/admin/export/low-stock-pdf', [AdminController::class, 'exportLowStockPdf'])->name('admin.export.low-stock-pdf');

    // Payment and settings routes
    Route::get('/admin/payments', [AdminController::class, 'payments'])->name('admin.payments');
    Route::post('/admin/payments/{id}/refund', [AdminController::class, 'refundPayment'])->name('admin.payments.refund');
    Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');

    Route::post('/admin/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
});



// Doctor Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/doctor/dashboard', [DoctorController::class, 'dashboard'])->name('doctor.dashboard');
    Route::get('/doctor/patients', [DoctorController::class, 'patients'])->name('doctor.patients');
    Route::post('/doctor/patients', [DoctorController::class, 'storePatient'])->name('doctor.patients.store');
    Route::get('/doctor/appointments', [DoctorController::class, 'appointments'])->name('doctor.appointments');
    Route::post('/doctor/appointments', [DoctorController::class, 'storeAppointment'])->name('doctor.appointments.store');
    Route::put('/doctor/appointments/{id}/confirm', [DoctorController::class, 'confirmAppointment'])->name('doctor.appointments.confirm');
    Route::put('/doctor/appointments/{id}/complete', [DoctorController::class, 'completeAppointment'])->name('doctor.appointments.complete');
    Route::put('/doctor/appointments/{id}/cancel', [DoctorController::class, 'cancelAppointment'])->name('doctor.appointments.cancel');
    Route::get('/doctor/profile', [DoctorController::class, 'profile'])->name('doctor.profile');
    Route::put('/doctor/profile', [DoctorController::class, 'updateProfile'])->name('doctor.profile.update');
    Route::post('/doctor/profile/picture', [DoctorController::class, 'updateProfilePicture'])->name('doctor.profile.picture');
    Route::put('/doctor/schedule', [DoctorController::class, 'updateSchedule'])->name('doctor.schedule.update');
    Route::get('/doctor/calendar', [DoctorController::class, 'calendar'])->name('doctor.calendar');
    Route::get('/doctor/prescriptions', [DoctorController::class, 'prescriptions'])->name('doctor.prescriptions');
    Route::post('/doctor/prescriptions', [DoctorController::class, 'storePrescription'])->name('doctor.prescriptions.store');
    Route::put('/doctor/prescriptions/{id}', [DoctorController::class, 'updatePrescription'])->name('doctor.prescriptions.update');
    Route::delete('/doctor/prescriptions/{id}', [DoctorController::class, 'deletePrescription'])->name('doctor.prescriptions.delete');
});

// Patient Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/patient/dashboard', [PatientController::class, 'dashboard'])->name('patient.dashboard');
    Route::get('/patient/appointments', [PatientController::class, 'appointments'])->name('patient.appointments');
    Route::get('/patient/prescriptions', [PatientController::class, 'prescriptions'])->name('patient.prescriptions');
    Route::get('/patient/pharmacy', [PatientController::class, 'pharmacy'])->name('patient.pharmacy');
    Route::get('/patient/calendar', [PatientController::class, 'calendar'])->name('patient.calendar');
    Route::get('/patient/health-tips', [HealthTipsController::class, 'index'])->name('patient.health-tips');
    Route::get('/patient/profile', [PatientController::class, 'profile'])->name('patient.profile');
    Route::put('/patient/profile', [PatientController::class, 'updateProfile'])->name('patient.profile.update');
    Route::put('/patient/medical-history', [PatientController::class, 'updateMedicalHistory'])->name('patient.medical-history.update');
    Route::post('/patient/appointments', [PatientController::class, 'storeAppointment'])->name('patient.appointments.store');
    Route::delete('/patient/appointments/{id}', [PatientController::class, 'cancelAppointment'])->name('patient.appointments.cancel');

    // Payment routes
    Route::post('/patient/purchase-medicine', [PaymentController::class, 'processMedicinePurchase'])->name('patient.purchase.medicine');
    Route::post('/patient/purchase-prescription', [PaymentController::class, 'processPrescriptionPurchase'])->name('patient.purchase.prescription');
    Route::post('/patient/confirm-payment', [PaymentController::class, 'confirmPaymentIntent'])->name('patient.confirm.payment');

    // Calendar routes
    Route::get('/calendar/events', [CalendarController::class, 'getEvents'])->name('calendar.events');


});

// General Dashboard Route (redirects based on user role)
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'doctor') {
        return redirect()->route('doctor.dashboard');
    } elseif ($user->role === 'patient') {
        return redirect()->route('patient.dashboard');
    }
    return view('middle');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// CSRF token refresh route
Route::get('/csrf-token', function () {
    return response()->json(['csrf_token' => csrf_token()]);
});


