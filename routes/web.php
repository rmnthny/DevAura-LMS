
<?php

use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\LibraryImportController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use App\Support\Rbac;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| LMS MODULE ROUTES
|--------------------------------------------------------------------------
| Preserve the existing routes for inventory, attendance,
| circulation, and reporting.
*/

require __DIR__.'/inventory.php';
require __DIR__.'/attendance.php';
require __DIR__.'/circulation.php';
require __DIR__.'/reporting.php';

/*
|--------------------------------------------------------------------------
| PUBLIC WEBSITE — REACT HOME & ABOUT
|--------------------------------------------------------------------------
| Guests see the React public website.
| Authenticated users retain their existing LMS landing redirect.
| Laravel continues handling authentication and backend operations.
*/

Route::get('/', function () {
    if (auth()->check()) {
        return to_route(Rbac::landingRoute(auth()->user()));
    }

    return view('public.home');
});

Route::view('/about', 'public.about')
    ->name('public.about');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION PAGES
|--------------------------------------------------------------------------
*/

Route::middleware(['prevent-back', 'guest'])->group(function () {
    Route::view('/login', 'auth.login')->name('login');

    Route::view('/verify-email', 'auth.verify')
        ->name('otp.form');
});

/*
|--------------------------------------------------------------------------
| SECURE LMS ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('secure')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->middleware('permission:profile.update')
        ->name('profile.edit');

    Route::get('/members', [MemberController::class, 'index'])
        ->middleware('permission:members.manage')
        ->name('members.index');

    Route::post('/members/qr-sheet', [MemberController::class, 'qrSheet'])
        ->middleware('permission:members.manage')
        ->name('members.qr-sheet');

    /*
    |----------------------------------------------------------------------
    | Superadmin Member Management
    |----------------------------------------------------------------------
    */

    Route::middleware('role:superadmin')->group(function () {

        Route::get('/members/create', [MemberController::class, 'create'])
            ->name('members.create');

        Route::get(
            '/members/import-template',
            [LibraryImportController::class, 'template']
        )
            ->defaults('kind', 'members')
            ->name('members.import-template');

        Route::post(
            '/members/import',
            [LibraryImportController::class, 'store']
        )
            ->defaults('kind', 'members')
            ->name('members.import');
    });

    Route::get('/members/{member}/edit', [MemberController::class, 'edit'])
        ->middleware('permission:members.manage')
        ->name('members.edit');

    Route::get('/my-qr-card', [MemberController::class, 'myQrCard'])
        ->middleware('permission:qr.own')
        ->name('members.my-qr-card');

    /*
    |----------------------------------------------------------------------
    | Accounts and Roles
    |----------------------------------------------------------------------
    */

    Route::get('/accounts', [UserRoleController::class, 'index'])
        ->middleware('role:superadmin|admin')
        ->name('accounts.index');

    Route::middleware('role:superadmin')
        ->prefix('roles/permissions')
        ->name('roles.permissions.')
        ->group(function () {

            Route::get(
                '/',
                [RolePermissionController::class, 'index']
            )->name('index');

            Route::put(
                '/matrix',
                [RolePermissionController::class, 'updateMatrix']
            )->name('updateMatrix');

            Route::post(
                '/matrix/reset',
                [RolePermissionController::class, 'resetMatrix']
            )->name('matrix.reset');

            Route::put(
                '/{role}',
                [RolePermissionController::class, 'update']
            )->name('update');

            Route::post(
                '/{role}/reset',
                [RolePermissionController::class, 'reset']
            )->name('reset');
        });
});

/*
|--------------------------------------------------------------------------
| CSRF TOKEN API
|--------------------------------------------------------------------------
*/

Route::get('/api-csrf', fn () => response()
    ->json(['csrf_token' => csrf_token()])
    ->header('Cache-Control', 'no-store'))
    ->name('api.csrf');

/*
|--------------------------------------------------------------------------
| API VERSION 1
|--------------------------------------------------------------------------
*/

Route::prefix('api/v1')
    ->name('api.v1.')
    ->group(function () {

        /*
        |------------------------------------------------------------------
        | Guest Authentication API
        |------------------------------------------------------------------
        */

        Route::middleware(['prevent-back', 'guest'])
            ->group(function () {

                Route::post(
                    '/login',
                    [LoginController::class, 'login']
                )
                    ->middleware('throttle:login')
                    ->name('login.attempt');

                Route::post(
                    '/verify-otp',
                    [OtpVerificationController::class, 'verify']
                )
                    ->middleware('throttle:otp-verify')
                    ->name('otp.verify');

                Route::post(
                    '/verify-otp/resend',
                    [OtpVerificationController::class, 'resend']
                )
                    ->middleware('throttle:otp-resend')
                    ->name('otp.resend');
            });

        /*
        |------------------------------------------------------------------
        | Secure API Routes
        |------------------------------------------------------------------
        */

        Route::middleware('secure')->group(function () {

            Route::get('/me', [ProfileController::class, 'me'])
                ->middleware('permission:profile.update')
                ->name('me');

            Route::post('/logout', [LoginController::class, 'logout'])
                ->name('logout');

            Route::put('/profile', [ProfileController::class, 'update'])
                ->middleware('permission:profile.update')
                ->name('profile.update');

            Route::get('/my-qr-card', [MemberController::class, 'myQrCard'])
                ->middleware('permission:qr.own')
                ->name('members.my-qr-card');

            Route::get(
                '/members/{member}/qr-card',
                [MemberController::class, 'qrCard']
            )
                ->middleware('permission:qr.own|members.manage')
                ->name('members.qr-card');

            /*
            |--------------------------------------------------------------
            | Superadmin Member API
            |--------------------------------------------------------------
            */

            Route::middleware('role:superadmin')
                ->prefix('members')
                ->name('members.')
                ->group(function () {

                    Route::post(
                        '/',
                        [MemberController::class, 'store']
                    )->name('store');
                });

            Route::middleware([
                'role:superadmin',
                'permission:members.delete'
            ])
                ->prefix('members')
                ->name('members.')
                ->group(function () {

                    Route::get(
                        '/archive',
                        [MemberController::class, 'archive']
                    )->name('archive');

                    Route::post(
                        '/{member}/restore',
                        [MemberController::class, 'restore']
                    )->name('restore');

                    Route::delete(
                        '/{member}',
                        [MemberController::class, 'destroy']
                    )->name('destroy');
                });

            /*
            |--------------------------------------------------------------
            | Member Management API
            |--------------------------------------------------------------
            */

            Route::middleware('permission:members.manage')
                ->prefix('members')
                ->name('members.')
                ->group(function () {

                    Route::get(
                        '/',
                        [MemberController::class, 'index']
                    )->name('index');

                    Route::get(
                        '/{member}',
                        [MemberController::class, 'show']
                    )->name('show');

                    Route::put(
                        '/{member}',
                        [MemberController::class, 'update']
                    )->name('update');
                });

            /*
            |--------------------------------------------------------------
            | Admin User API
            |--------------------------------------------------------------
            */

            Route::middleware('role:superadmin|admin')
                ->prefix('admin')
                ->name('admin.')
                ->group(function () {

                    Route::get(
                        '/users',
                        [UserRoleController::class, 'index']
                    )->name('users.index');

                    Route::patch(
                        '/users/{user}/role',
                        [UserRoleController::class, 'updateRole']
                    )->name('users.role');
                });

            /*
            |--------------------------------------------------------------
            | Superadmin User API
            |--------------------------------------------------------------
            */

            Route::middleware([
                'role:superadmin',
                'permission:roles.manage'
            ])
                ->prefix('admin')
                ->name('admin.')
                ->group(function () {

                    Route::patch(
                        '/users/{user}/status',
                        [UserRoleController::class, 'updateStatus']
                    )->name('users.status');

                    Route::post(
                        '/users/{user}/transfer-superadmin',
                        [UserRoleController::class, 'transfer']
                    )->name('users.transfer');
                });
        });
    });
