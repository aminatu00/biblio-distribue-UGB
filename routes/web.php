<?php

use Illuminate\Support\Facades\Route;
use App\Models\Etudiant;
use App\Models\EtudiantUGB;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\EtudiantUGBController;
use App\Http\Controllers\OuvrageController;
use App\Http\Controllers\AuteurController;

use App\Http\Controllers\OuvrageUGBController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\PretController;
use App\Http\Controllers\PretUGBController;
use App\Http\Controllers\EmployeUGBController;
use App\Http\Controllers\AuteurUGBController;
use App\Http\Controllers\SyncController;
use App\Http\Controllers\Auth\AdminLoginController;



use App\Http\Controllers\AdminUadDashboardController;
use App\Http\Controllers\AdminUgbDashboardController;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});









Route::resource('ouvragesugb', OuvrageUGBController::class);

Route::resource('etudiantsugb', EtudiantUGBController::class);


Route::resource('pretsugb', PretUGBController::class);


Route::resource('employesugb', EmployeUGBController::class);


Route::resource('auteursugb', AuteurUGBController::class);


Route::get('/sync-auteurs', [SyncController::class, 'auteurs'])->name('sync.auteurs');


// 🔐 Formulaires de connexion séparés
Route::get('/login-uad', function () {
    return view('auth.login-ugb');
})->name('login.ugb.form');

Route::get('/login-ugb', function () {
    return view('auth.login-ugb');
})->name('login.ugb.form');



// 🔐 Traitement connexion UAD

// 🔐 Traitement connexion UGB
Route::post('/login-ugb', [EtudiantUGBController::class, 'login'])->name('login.ugb');


Route::get('/espace-etudiant-ugb', function () {
    if (!session()->has('etudiant_ugb')) {
        return redirect()->route('login.ugb.form')->withErrors(['Accès refusé. Veuillez vous connecter.']);
    }

    $etudiant = EtudiantUGB::find(session('etudiant_ugb'));

    return view('etudiantsugb.dashboard', compact('etudiant'));
})->name('etudiantsugb.dashboard');



Route::get('/espace-etudiant', function () {
    if (!session()->has('etudiant')) {
        return redirect()->route('login.uad.form')->withErrors(['Accès refusé. Veuillez vous connecter.']);
    }


    return view('etudiantsuad.dashboard', compact('etudiant'));
})->name('etudiants.dashboard');

Route::post('/logout', function () {
    session()->forget('etudiant');
    session()->forget('etudiant_ugb');
    return redirect('/');
})->name('logout');



Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login']);


Route::middleware(['auth:admin'])->group(function () {
    Route::get('/adminuad/dashboard', [AdminUadDashboardController::class, 'index'])->name('adminuad.dashboard');
    Route::get('/adminugb/dashboard', [AdminUgbDashboardController::class, 'index'])->name('adminugb.dashboard');
});

Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');

Route::get('/admin/all-etudiants', [App\Http\Controllers\AdminController::class, 'allEtudiants'])->name('admin.all-etudiants');















// Déconnexion
Route::get('/logout-uad', function () {
    session()->forget('etudiant_uad');
    return redirect('/login-uad');
})->name('logout.uad');

// Même chose pour UGB
Route::get('/dashboard-ugb', [EtudiantUGBController::class, 'dashboard'])->name('dashboard.ugb');
Route::get('/bibliotheque-ugb', [EtudiantUGBController::class, 'bibliotheque'])->name('bibliotheque.ugb');
Route::post('/emprunter-ugb/{id}', [EtudiantUGBController::class, 'emprunter'])->name('emprunter.ugb');

Route::post('/logout-ugb', function () {
    session()->forget('etudiant_ugb');
    // return redirect()->route('login.ugb.form');
    return redirect('/'); 
})->name('logout.ugb');

Route::get('/mes-emprunts-ugb', [EtudiantUGBController::class, 'mesEmprunts'])->name('mes.emprunts.ugb');

Route::post('/emprunter-uad/{id}', [EtudiantUGBController::class, 'emprunterDepuisUAD'])->name('emprunter.uad');

Route::get('/pretsugb.index', [PretUGBController::class, 'index']);
