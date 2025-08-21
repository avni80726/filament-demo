<?php

use App\Livewire\Form;

\Illuminate\Support\Facades\Route::get('form', Form::class);

Route::group(['middleware' => ['auth', 'session.expiry']], function() {
    
});

Route::get('/check-session', function() {
    return response()->json([
        'expired' => !auth()->check()
    ]);
})->middleware(['web', 'auth']);

Route::get('/admin/session-check', function() {
    return filament()->auth()->check() 
        ? response()->noContent() 
        : response()->json(['message' => 'Unauthenticated'], 401);
})->name('filament.admin.session.check')->middleware('web');