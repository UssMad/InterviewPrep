<?php

use App\Http\Controllers\AllConceptsController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\ConceptController;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DomainController;
use App\Http\Controllers\GeneratedQuestionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('domains', DomainController::class)->except(['show']);
    Route::resource('domains.concepts', ConceptController::class);
    Route::patch('domains/{domain}/concepts/{concept}/status', [ConceptController::class, 'updateStatus'])
        ->name('concepts.updateStatus');

    Route::post('domains/{domain}/concepts/{concept}/generate', [GeneratedQuestionController::class, 'store'])
        ->name('questions.generate');

    Route::delete('domains/{domain}/concepts/{concept}/questions/{generatedQuestion}', [GeneratedQuestionController::class, 'destroy'])
        ->name('questions.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/concepts', [AllConceptsController::class, 'index'])->name('concepts.all');

    Route::get('/archives', [ArchiveController::class, 'index'])->name('archives.index');
    Route::patch('/archives/{id}/restore', [ArchiveController::class, 'restore'])->name('archives.restore');

    Route::get('/test-groq', function () {
        $response = Http::withoutVerifying()->withHeaders([
            'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.groq.com/openai/v1/chat/completions', [
            'model'    => 'llama-3.3-70b-versatile',
            'messages' => [
                ['role' => 'user', 'content' => 'Say hello in one sentence.']
            ],
        ]);

        return $response->json();
    });
});

require __DIR__.'/auth.php';
