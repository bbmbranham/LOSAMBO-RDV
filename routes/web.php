<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\rdv;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Routes existantes (GET)
Route::get('/', [rdv::class, 'login'])->name('login');
Route::get('/dashboard', [rdv::class, 'dashboard'])->name('dashboard');

// Routes de gestion (GET) - Affiche les utilisateurs par rôle et la liste des rôles
Route::get('/admin', [rdv::class, 'admin'])->name('admin');
Route::get('/croyant', [rdv::class, 'croyants'])->name('croyants');
Route::get('/pasteurs', [rdv::class, 'pasteurs'])->name('pasteurs');
Route::get('/roles', [rdv::class, 'roles'])->name('roles'); // Renommé pour la cohérence avec la redirection

// Routes de gestion (POST) - Logique d'insertion et de changement d'état/rôle
Route::post('/roles', [rdv::class, 'storeRole'])->name('rolesinsert');
Route::post('/user/{userId}/change-role', [rdv::class, 'changeRole'])->name('users.change_role');
Route::post('/user/{userId}/toggle-status', [rdv::class, 'toggleStatus'])->name('users.toggle_status');


// Autres routes existantes
Route::get('/croyant_dashboard', [rdv::class, 'croyant_dashboard'])->name('croyant_dashboard');
Route::get('/historique rdv', [rdv::class, 'his_rdv'])->name('his_rdv');
Route::get('/me_rdv', [rdv::class, 'me_rdv'])->name('me_rdv');
Route::get('/croyant/mes-demandes', [rdv::class, 'mesDemandes'])->name('me_rdv');
Route::post('/rdv/annuler/{id}', [rdv::class, 'annuler'])->name('rdv.annuler');

Route::get('/programme rdv', [rdv::class, 'p_rdv'])->name('p_rdv');

Route::get('/past_dashboard', [rdv::class, 'past_dashboard'])->name('past_dashboard');
Route::get('/creer_rdv', [rdv::class, 'creer_rdv'])->name('creer_rdv');
Route::get('/gestion_rdv', [rdv::class, 'gestion_rdv'])->name('gestion_rdv');
Route::get('/reprogrammation', [rdv::class, 'reprogrammation'])->name('reprogrammation');
Route::get('/demande_rdv', [rdv::class, 'demandes'])->name('demande_rdv');

// Routes d'insertion d'utilisateurs
Route::post('/ajout-admin', [rdv::class, 'storeAdmin'])->name('ajoutadmin');
Route::post('/ajout-pasteur', [rdv::class, 'storePasteur'])->name('ajoutpasteur');
Route::post('/ajout-croyant', [rdv::class, 'storeCroyant'])->name('ajoutcroyant');

//route creer rdv
Route::post('/creer-rdv', [rdv::class, 'storeRdv'])->name('rdv.store');



Route::post('/login', [rdv::class, 'connexion'])->name('login.process');


Route::get('/catalogue-rdv', [rdv::class, 'p_rdv'])->name('croyant.catalogue');
Route::get('/pasteur/demandes', [rdv::class, 'demandes'])->name('pasteur.demandes');

Route::post('/demander-rdv', [rdv::class, 'demander'])->name('rdv.demander');
Route::post('/rdv/accepter/{id}', [rdv::class, 'accepter'])->name('rdv.accepter');
Route::post('/rdv/reprogrammer/{id}', [rdv::class, 'reprogrammer'])->name('rdv.reprogrammer');

Route::post('/rdv/{id}/accepter', [rdv::class, 'accepter'])->name('rdv.accepter');


