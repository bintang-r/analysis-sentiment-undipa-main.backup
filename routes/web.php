<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::redirect('/', '/login');

// Test route untuk debug Livewire
Route::get('/test-livewire', function () {
    return view('test-livewire');
});

// Test Import class
Route::get('/test-import', function () {
    try {
        $import = new App\Livewire\Comment\Import();
        return 'Import class loaded successfully!';
    } catch (Exception $e) {
        return 'ERROR: ' . $e->getMessage() . '<br><pre>' . $e->getTraceAsString() . '</pre>';
    }
});

// Test session
Route::get('/test-session', function () {
    return response()->json([
        'session_driver' => config('session.driver'),
        'session_id' => session()->getId(),
        'csrf_token' => csrf_token(),
        'user' => auth()->check() ? auth()->user()->username_232187 : 'Not logged in',
    ]);
});

Route::middleware('auth', 'verified', 'force.logout')
    ->namespace('App\Livewire')
    ->group(function () {

        /**
         * beranda / home
         */
        Route::get('beranda', Home\Index::class)
            ->name('home')
            ->middleware('roles:developer,superadmin,admin,user');

        /**
         * laporan / report
         */
        Route::prefix('laporan')->name('report.')
            ->middleware('roles:developer,superadmin,admin,user')
            ->group(function () {
                Route::get('/', Report\Index::class)->name('index');
            });

        /**
         * comment / komentar
         */
        Route::prefix('komentar')->name('comment.')
            ->middleware('roles:developer,superadmin,admin')
            ->group(function () {
                Route::get('/', Comment\Index::class)->name('index');
                Route::get('/import', Comment\Import::class)->name('import');
                Route::get('/quick-import', Comment\QuickImport::class)->name('quick-import');
            });

        /**
         * social media / media sosial
         */
        Route::prefix('sosial-media')->name('social-media.')
            ->middleware('roles:developer,superadmin,admin')
            ->group(function () {
                Route::get('/', SocialMedia\Index::class)->name('index');
            });

        /**
         * Pengguna / User
         */
        Route::prefix('pengguna')
            ->name('user.')
            ->middleware('roles:developer,superadmin,admin')
            ->group(function () {
                Route::get('/', User\Index::class)->name('index');
                Route::get('/tambah', User\Create::class)->name('create');
                Route::get('/sunting/{id}', User\Edit::class)->name('edit');
            });

        /**
         * pengaturan / setting
         */
        Route::prefix('pengaturan')
            ->name('setting.')
            ->middleware('roles:developer,superadmin,admin,user')
            ->group(function () {
                Route::redirect('/', 'pengaturan/aplikasi');

                /**1
                 * profil / profile
                 */
                Route::prefix('profil')->name('profile.')->group(function () {
                    Route::get('/', Setting\Profile\Index::class)->name('index');
                });

                /**
                 * akun / account
                 */
                Route::prefix('akun')->name('account.')->group(function () {
                    Route::get('/', Setting\Account\Index::class)->name('index');
                });
            });
    });
