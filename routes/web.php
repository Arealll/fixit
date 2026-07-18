<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceOrderController;
use App\Http\Controllers\SparepartController;
use App\Models\Invoice;
use App\Models\Review;
use App\Models\ServiceOrder;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $reviews = Review::with('serviceOrder.customer')->latest()->take(3)->get();

    return view('welcome', compact('reviews'));
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->isAdmin()) {
        return redirect()->route('dashboard.admin');
    }

    return redirect()->route('service-orders.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('service-orders', ServiceOrderController::class);
    Route::post('/service-orders/{serviceOrder}/invoice', [ServiceOrderController::class, 'generateInvoice'])->name('service-orders.invoice');
    Route::post('/service-orders/{serviceOrder}/pay', [ServiceOrderController::class, 'pay'])->name('service-orders.pay');
    Route::post('/service-orders/{serviceOrder}/parts', [ServiceOrderController::class, 'addPart'])->name('service-orders.parts.store');
    Route::delete('/service-orders/{serviceOrder}/parts/{part}', [ServiceOrderController::class, 'removePart'])->name('service-orders.parts.destroy');
    Route::post('/service-orders/{serviceOrder}/review', [ServiceOrderController::class, 'storeReview'])->name('service-orders.review.store');

    Route::middleware('role:admin')->group(function () {
        Route::resource('spareparts', SparepartController::class);

        Route::get('/dashboard-admin', function () {
            $stats = [
                'total' => ServiceOrder::count(),
                'menunggu' => ServiceOrder::where('status', 'menunggu')->count(),
                'dikerjakan' => ServiceOrder::where('status', 'dikerjakan')->count(),
                'selesai' => ServiceOrder::where('status', 'selesai')->count(),
                'pendapatan' => Invoice::whereNotNull('paid_at')->sum('total'),
            ];

            return view('dashboard-admin', compact('stats'));
        })->name('dashboard.admin');
    });
});

require __DIR__.'/auth.php';
