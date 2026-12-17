<?php

use App\Models\Transaction;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

Route::get('/struk/{transaction}', function (Transaction $transaction) {
    $transaction->load(['items', 'customer', 'user']);

    return view('struk', compact('transaction'));
})->middleware('auth')->name('struk.show');
