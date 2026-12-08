<?php

use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TelegramWebhookController;
use App\Models\Mentor;
use App\Models\Package;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $mentors = Mentor::latest()->get();

    return view('landing', compact('mentors'));
});
Route::get('/about-us', function () {
    return view('about-us');
});

Route::get('/class', function () {
    $packages = Package::where('is_active', true)
        ->latest()
        ->get();

    return view('kelas', compact('packages'));
});



Route::get('/visi-misi', function () {
    return view('visi-misi');
});
Route::get('/register', function () {
    return view('regist');
});


Route::get('/register', [RegisterController::class, 'index'])->name('regist');
Route::post('/checkout', [RegisterController::class, 'process'])->name('checkout.process');
Route::get('/checkout/{invoice_number}', [RegisterController::class, 'show'])->name('checkout.show');
Route::post('api/telegram/webhook', [TelegramWebhookController::class, 'handle'])->name('telegram.webhook');
