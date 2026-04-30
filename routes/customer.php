<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\Customer\Auth\LoginController;
use App\Http\Controllers\Customer\Auth\RegisterController;
use App\Http\Controllers\Customer\Auth\SocialAuthController;
use App\Http\Controllers\Customer\Auth\ForgotPasswordController;
use App\Http\Controllers\Customer\SystemController;
use App\Http\Controllers\Customer\RewardPointController;
use App\Http\Controllers\Customer\PaymentController;

/*
|--------------------------------------------------------------------------
| Fallback Auth Error
|--------------------------------------------------------------------------
*/
Route::get('authentication-failed', function () {
    return response()->json([
        'errors' => [
            ['code' => 'auth-001', 'message' => 'Unauthorized.']
        ]
    ], 401);
})->name('authentication-failed');


/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/
Route::prefix('customer')->name('customer.')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Auth Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('auth')->name('auth.')->group(function () {

        // Login
        Route::get('login', [LoginController::class, 'login'])->name('login');
        Route::post('login', [LoginController::class, 'submit']);
        Route::get('logout', [LoginController::class, 'logout'])->name('logout');

        Route::get('code/captcha/{tmp}', [LoginController::class, 'captcha'])->name('default-captcha');
        Route::get('get-login-modal-data', [LoginController::class, 'get_login_modal_data']);

        // Register
        Route::get('sign-up', [RegisterController::class, 'register'])->name('sign-up');
        Route::post('sign-up', [RegisterController::class, 'submit']);
        Route::get('check/{id}', [RegisterController::class, 'check']);

        Route::post('verify', [RegisterController::class, 'verify'])->name('verify');
        Route::post('ajax-verify', [RegisterController::class, 'ajax_verify']);
        Route::post('resend-otp', [RegisterController::class, 'resend_otp']);

        // Social Auth
        Route::get('update-phone/{id}', [SocialAuthController::class, 'editPhone']);
        Route::post('update-phone/{id}', [SocialAuthController::class, 'updatePhone']);

        Route::get('login/{service}', [SocialAuthController::class, 'redirectToProvider']);
        Route::get('login/{service}/callback', [SocialAuthController::class, 'handleProviderCallback']);

        // Password Reset
        Route::get('recover-password', [ForgotPasswordController::class, 'reset_password']);
        Route::post('forgot-password', [ForgotPasswordController::class, 'reset_password_request']);

        Route::get('otp-verification', [ForgotPasswordController::class, 'otp_verification']);
        Route::post('otp-verification', [ForgotPasswordController::class, 'otp_verification_submit']);

        Route::get('reset-password', [ForgotPasswordController::class, 'reset_password_index']);
        Route::post('reset-password', [ForgotPasswordController::class, 'reset_password_submit']);

        Route::post('resend-otp-reset-password', [ForgotPasswordController::class, 'ajax_resend_otp']);
    });


    /*
    |--------------------------------------------------------------------------
    | System Routes
    |--------------------------------------------------------------------------
    */
    Route::controller(SystemController::class)->group(function () {
        Route::get('set-payment-method/{name}', 'set_payment_method')->name('set-payment-method');
        Route::get('set-shipping-method', 'set_shipping_method');
        Route::post('choose-shipping-address', 'choose_shipping_address');
        Route::post('choose-shipping-address-other', 'choose_shipping_address_other');
        Route::post('choose-billing-address', 'choose_billing_address');
    });


    /*
    |--------------------------------------------------------------------------
    | Reward Points (Protected)
    |--------------------------------------------------------------------------
    */
    Route::middleware('auth:customer')->prefix('reward-points')->name('reward-points.')->group(function () {
        Route::get('convert', [RewardPointController::class, 'convert'])->name('convert');
    });


    /*
    |--------------------------------------------------------------------------
    | Payment
    |--------------------------------------------------------------------------
    */
    Route::post('web-payment-request', [PaymentController::class, 'payment']);
    Route::post('customer-add-fund-request', [PaymentController::class, 'customer_add_to_fund_request']);
});
