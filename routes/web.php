<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisitorController;

// Visitor creation and storage
Route::get('/visitor/create', [VisitorController::class, 'create'])->name('visitor.create');
Route::post('/visitor/store', [VisitorController::class, 'store'])->name('visitor.store');

// Demo details
Route::get('/visitor/demo/{visitorId}', [VisitorController::class, 'createDemoForm'])->name('visitor.demo');
Route::post('visitor/demo/store', [VisitorController::class, 'storeDemoDetails'])->name('demo.store');
Route::get('/visitor/demo/view/{visitorId}', [VisitorController::class, 'showDemoDetails'])->name('demo.view');

// Quotation creation
Route::get('visitor/quotation/{visitorId}', [VisitorController::class, 'createQuotation'])->name('visitor.quotation');
Route::post('visitor/quotation/store-quotation/{visitorId}', [VisitorController::class, 'storeQuotation'])->name('visitor.storeQuotation');

// AJAX routes
Route::get('/get-models/{product_id}', [VisitorController::class, 'getModels']);
Route::get('/get-price/{model_name}', [VisitorController::class, 'getPrice']);

// (Possibly deprecated) ASM form
Route::get('/visitor/quotation/{id}', [VisitorController::class, 'asmQuotationForm']);

// Visitor list
Route::get('/visitor/list', [VisitorController::class, 'list'])->name('visitor.list');

// NEW: Show specific quotation details
Route::get('/visitor/{visitorID}/quotation/{quotationID}/details', [VisitorController::class, 'showQuotationDetails'])->name('visitor.quotationShow');

// NEW: Submit invoice for a specific quotation
Route::post('/visitor/{visitorID}/quotation/{quotationID}/submit-invoice', [VisitorController::class, 'submitInvoice'])->name('visitor.quotation.submitInvoice');

// Payment details (still visitor-based)
Route::get('/visitor/quotation/{visitorID}/payment-details', [VisitorController::class, 'showPaymentDetails'])->name('visitor.paymentDetails');

// Store payment for a visitor (might be expanded later)
Route::post('/visitor/{visitorID}/payments', [VisitorController::class, 'storePayment'])->name('visitor.storePayment');

// Add payment to a specific quotation
Route::get('/visitor/{visitorID}/quotation/{quotationID}/add-payment', [VisitorController::class, 'addPayment'])->name('visitor.addPayment');

// NEW: Edit specific quotation
Route::get('/visitor/quotation/{visitorID}/edit/{quotationID}', [VisitorController::class, 'editQuotation'])->name('visitor.quotationedit');

// NEW: Update specific quotation
Route::put('/visitor/quotation/{visitorID}/update/{quotationID}', [VisitorController::class, 'updateQuotation'])->name('visitor.quotationUpdate');

// NEW: Cancel/delete specific quotation
Route::delete('/visitor/quotation/{visitorID}/destroy/{quotationID}', [VisitorController::class, 'deleteQuotation'])->name('visitor.quotationDestroy');

// NEW: Print specific quotation
Route::get('/quotation/{visitorID}/print/{quotationID}', [VisitorController::class, 'printQuotation'])->name('quotation.print');

// Print payment for a visitor
Route::get('/visitor/{id}/print-payment', [VisitorController::class, 'printPayment'])->name('visitor.printPayment');
