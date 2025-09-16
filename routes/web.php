<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\NotesFeedbackController;
use App\Http\Controllers\ContactController;


Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::controller(HomeController::class)->group(function () {
Route::get('/', 'index')->name('index');
Route::get('/index', 'index')->name('index');
Route::get('/index2', 'index2')->name('index2');
Route::get('/index3', 'index3')->name('index3');
Route::get('/medicaltourism', 'index4')->name('medicaltourism');
Route::get('/about', 'about')->name('about');
Route::get('/destination','destination')->name('destination');
Route::get('/destinationdetails','destinationdetails')->name('destinationdetails');
Route::get('/tour','tour')->name('tour');
Route::get('/faqs','faqs')->name('faqs');
Route::get('/tourdetails','tourdetails')->name('tourdetails');
Route::get('/blog','blog')->name('blog');
Route::get('/blogdetails','blogdetails')->name('blogdetails');
Route::get('/Acibadem','Acibadem')->name('Acibadem');
Route::get('/Cosmetics','Cosmetics')->name('Cosmetics');
Route::get('/wellness','wellness')->name('wellness');
Route::get('/contact','contact')->name('contact');
Route::get('/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/reservations/store', [ReservationController::class, 'store'])->name('reservations.store');
Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])->name('reservations.show');
Route::get('/reservationshow', [ReservationController::class, 'view']);

Route::post('/save-notes-feedback', [NotesFeedbackController::class, 'store'])->name('save.notes.feedback');
// Show the Contact Us form
Route::get('/contactus', [ContactController::class, 'showForm'])->name('contactus.show');

// Handle form submission
Route::post('/contactus', [ContactController::class, 'submitForm'])->name('contactus.submit');
Route::get('/inquiry', [HomeController::class, 'showForm'])->name('inquiry.form');
Route::post('/inquiry', [HomeController::class, 'store'])->name('inquiry.submit');
});