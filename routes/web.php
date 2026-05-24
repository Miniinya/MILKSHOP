<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PaymentTransactionController as AdminPaymentTransactionController;
use App\Http\Controllers\Admin\NutritionRoadmapController as AdminNutritionRoadmapController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SupportConversationController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RoadmapController;
use App\Http\Controllers\ShopController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::get('/products/{product}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/roadmaps', [RoadmapController::class, 'index'])->name('roadmaps.index');
Route::get('/roadmaps/{roadmap}', [RoadmapController::class, 'show'])->name('roadmaps.show');

Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('chatbot.ask');

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{productId}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{productId}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [OrderHistoryController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderHistoryController::class, 'show'])->name('orders.show');

    Route::get('/support', [ConversationController::class, 'index'])->name('support.index');
    Route::get('/support/messages', [ConversationController::class, 'messages'])->name('support.messages');
    Route::post('/support/messages', [ConversationController::class, 'store'])->name('support.store');
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/roadmaps/{roadmap}/favorite', [RoadmapController::class, 'toggleFavorite'])->name('roadmaps.favorite.toggle');

    Route::get('/payment/vnpay/{order}', [PaymentController::class, 'redirectToVnpay'])
        ->whereNumber('order')
        ->name('payment.vnpay.redirect');
});

Route::get('/payment/vnpay/return', [PaymentController::class, 'vnpayReturn'])->name('payment.vnpay.return');
Route::get('/api/vnpay/return', [PaymentController::class, 'vnpayReturn'])->name('payment.vnpay.return.api');

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth','admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('brands', BrandController::class)->except(['show']);
    Route::resource('tags', TagController::class)->except(['show']);
    Route::resource('roadmaps', AdminNutritionRoadmapController::class)->except(['show']);

    Route::resource('users', UserController::class)
        ->only(['index','destroy']);
    Route::patch('users/{user}/role',
        [UserController::class, 'updateRole']
    )->name('users.updateRole');

    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::get('payments', [AdminPaymentTransactionController::class, 'index'])->name('payments.index');
    Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('reviews/{review}/status', [AdminReviewController::class, 'updateStatus'])->name('reviews.updateStatus');
    Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');

    Route::get('support', [SupportConversationController::class, 'index'])->name('support.index');
    Route::get('support/{conversation}', [SupportConversationController::class, 'show'])->name('support.show');
    Route::get('support/{conversation}/messages', [SupportConversationController::class, 'messages'])->name('support.messages');
    Route::post('support/{conversation}/send', [SupportConversationController::class, 'send'])->name('support.send');
    Route::patch('support/{conversation}/close', [SupportConversationController::class, 'close'])->name('support.close');

});
