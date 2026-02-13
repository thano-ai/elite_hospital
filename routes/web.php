<?php

use App\Http\Controllers\FrontFormController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/doctors', [PageController::class, 'doctors'])->name('doctors');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{post}', [PageController::class, 'blogShow'])->name('blog.show');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [FrontFormController::class, 'contactStore'])->name('contact.store');
Route::get('/booking', [PageController::class, 'booking'])->name('booking');
Route::post('/booking', [FrontFormController::class, 'bookingStore'])->name('booking.store');
Route::post('/newsletter', [FrontFormController::class, 'newsletterStore'])->name('newsletter.store');
