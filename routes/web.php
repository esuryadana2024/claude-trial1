<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\JournalEntryController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard'));
Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

Route::resource('accounts', AccountController::class);
Route::resource('journal-entries', JournalEntryController::class);
Route::post('journal-entries/{journalEntry}/post', [JournalEntryController::class, 'post'])->name('journal-entries.post');

Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('trial-balance', [ReportController::class, 'trialBalance'])->name('trial-balance');
    Route::get('general-ledger', [ReportController::class, 'generalLedger'])->name('general-ledger');
    Route::get('balance-sheet', [ReportController::class, 'balanceSheet'])->name('balance-sheet');
    Route::get('income-statement', [ReportController::class, 'incomeStatement'])->name('income-statement');
});
