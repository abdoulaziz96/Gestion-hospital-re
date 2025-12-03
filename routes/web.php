<?php



use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\MedecinController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DossierController;
use App\Http\Controllers\SalleController;

Route::get('/', function () {
    return view('welcome');
});

// Routes RESTful pour toutes les entités
Route::resource('patients', PatientController::class);
Route::resource('medecins', MedecinController::class);
Route::resource('consultations', ConsultationController::class);
Route::resource('dossiers', DossierController::class);
Route::resource('salles', SalleController::class);
