<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\VoyageController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\HistoriqueController;

/*
|--------------------------------------------------------------------------
| API Routes - Projet Réservation de Voitures
|--------------------------------------------------------------------------
| Toutes les routes sont préfixées automatiquement par /api
| Exemple : http://127.0.0.1:8000/api/vehicules
*/

/* =========================
   UTILISATEURS
========================= */
Route::get('/utilisateurs', [UtilisateurController::class, 'index']);
Route::get('/utilisateurs/{id}', [UtilisateurController::class, 'show']);
Route::post('/utilisateurs', [UtilisateurController::class, 'store']);
Route::put('/utilisateurs/{id}', [UtilisateurController::class, 'update']);
Route::delete('/utilisateurs/{id}', [UtilisateurController::class, 'destroy']);

/* =========================
   VÉHICULES
========================= */
Route::get('/vehicules', [VehiculeController::class, 'index']);
Route::get('/vehicules/{id}', [VehiculeController::class, 'show']);
Route::post('/vehicules', [VehiculeController::class, 'store']);
Route::put('/vehicules/{id}', [VehiculeController::class, 'update']);
Route::delete('/vehicules/{id}', [VehiculeController::class, 'destroy']);

/* =========================
   VOYAGES
========================= */
Route::get('/voyages', [VoyageController::class, 'index']);
Route::get('/voyages/{id}', [VoyageController::class, 'show']);
Route::post('/voyages', [VoyageController::class, 'store']);
Route::put('/voyages/{id}', [VoyageController::class, 'update']);
Route::delete('/voyages/{id}', [VoyageController::class, 'destroy']);

/* =========================
   RÉSERVATIONS
========================= */
Route::get('/reservations', [ReservationController::class, 'index']);
Route::get('/reservations/{id}', [ReservationController::class, 'show']);
Route::post('/reservations', [ReservationController::class, 'store']);
Route::put('/reservations/{id}', [ReservationController::class, 'update']);
Route::delete('/reservations/{id}', [ReservationController::class, 'destroy']);

/* =========================
   PAIEMENTS
========================= */
Route::get('/paiements', [PaiementController::class, 'index']);
Route::get('/paiements/{id}', [PaiementController::class, 'show']);
Route::post('/paiements', [PaiementController::class, 'store']);
Route::put('/paiements/{id}', [PaiementController::class, 'update']);
Route::delete('/paiements/{id}', [PaiementController::class, 'destroy']);

/* =========================
   NOTIFICATIONS
========================= */
Route::get('/notifications', [NotificationController::class, 'index']);
Route::get('/notifications/{id}', [NotificationController::class, 'show']);
Route::post('/notifications', [NotificationController::class, 'store']);
Route::put('/notifications/{id}', [NotificationController::class, 'update']);
Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);

/* =========================
   HISTORIQUES
========================= */
Route::get('/historiques', [HistoriqueController::class, 'index']);
Route::get('/historiques/{id}', [HistoriqueController::class, 'show']);
Route::post('/historiques', [HistoriqueController::class, 'store']);
Route::put('/historiques/{id}', [HistoriqueController::class, 'update']);
Route::delete('/historiques/{id}', [HistoriqueController::class, 'destroy']);
