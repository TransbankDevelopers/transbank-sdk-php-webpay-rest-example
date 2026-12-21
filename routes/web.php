<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('login', 'Auth\LoginController@showLoginForm')->name('login');
Route::post('login', 'Auth\LoginController@login');
Route::post('logout', 'Auth\LoginController@logout')->name('logout');

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware(['auth'])->group(function () {

    Route::get('/home', 'HomeController@welcome');

    # Webpay Plus
    Route::get('/webpayplus', function () {
        return view('webpayplus/index');
    });

    Route::get('/webpayplus/create', function () {
        return view('webpayplus/create');
    });

    Route::post('/webpayplus/create/', 'WebpayPlusController@createdTransaction');

    Route::any('/webpayplus/returnUrl', 'WebpayPlusController@commitTransaction');

    Route::get('/webpayplus/refund', 'WebpayPlusController@showRefund');
    Route::post('/webpayplus/refund', 'WebpayPlusController@refundTransaction');

    Route::get('/webpayplus/transactionStatus', 'WebpayPlusController@showGetStatus');
    Route::post('/webpayplus/transactionStatus', 'WebpayPlusController@getTransactionStatus');

    # Webpay Plus - Bines
    Route::get('/webpayplus/bines', function () {
        return view('webpayplus/bines/index');
    });

    Route::get('/webpayplus/bines/create', function () {
        return view('webpayplus/bines/create');
    });
    Route::post('/webpayplus/bines/create', 'WebpayPlusBinesController@createdTransaction');
    Route::any('/webpayplus/bines/returnUrl', 'WebpayPlusBinesController@commitTransaction');
    Route::get('/webpayplus/bines/refund', 'WebpayPlusBinesController@showRefund');
    Route::post('/webpayplus/bines/refund', 'WebpayPlusBinesController@refundTransaction');
    Route::post('/webpayplus/bines/transactionStatus', 'WebpayPlusBinesController@getTransactionStatus');

    # Webpay Plus Diferido
    Route::get('/webpayplus/diferido', function () {
        return view('webpayplus/diferido/index');
    });

    Route::get('/webpayplus/diferido/create', function () {
        return view('webpayplus/diferido/create');
    });
    Route::post('/webpayplus/diferido/create', 'WebpayPlusDeferredController@createDiferido');

    Route::any('/webpayplus/diferido/returnUrl', 'WebpayPlusDeferredController@commitDiferidoTransaction');

    Route::get('/webpayplus/diferido/capture', function () {
        return view('webpayplus/diferido/capture');
    });
    Route::post('/webpayplus/diferido/capture', 'WebpayPlusDeferredController@captureDiferido');


    Route::get('/webpayplus/diferido/refund', function () {
        return view('webpayplus/diferido/refund');
    });
    Route::post('/webpayplus/diferido/refund', 'WebpayPlusDeferredController@refundDiferido');

    Route::post('/webpayplus/diferido/status', 'WebpayPlusDeferredController@statusDiferido');




    # Webpay Plus Mall

    Route::get('/webpayplus/mall', function () {
        return view('webpayplus/mall_index', \App\Support\WebpayPlusMallIndexViewConfig::mall());
    });

    Route::get('/webpayplus/createMall','WebpayPlusMallController@createMall');
    Route::post('/webpayplus/createMall', 'WebpayPlusMallController@createdMallTransaction');

    Route::any('/webpayplus/mallReturnUrl', 'WebpayPlusMallController@commitMallTransaction');

    Route::get('/webpayplus/mallRefund', 'WebpayPlusMallController@showMallRefund');
    Route::post('/webpayplus/mallRefund', 'WebpayPlusMallController@refundMallTransaction');
    Route::post('/webpayplus/mallTransactionStatus', 'WebpayPlusMallController@getMallTransactionStatus');

    # Webpay Plus Mall Monotienda - Bines
    Route::get('/webpayplus/mall/monotienda-bines', function () {
        return view('webpayplus/mall_index', \App\Support\WebpayPlusMallIndexViewConfig::monotiendaBines());
    });
    Route::get('/webpayplus/mall/monotienda-bines/create', 'WebpayPlusMallMonotiendaBinesController@createMall');
    Route::post('/webpayplus/mall/monotienda-bines/create', 'WebpayPlusMallMonotiendaBinesController@createdMallTransaction');
    Route::any('/webpayplus/mall/monotienda-bines/returnUrl', 'WebpayPlusMallMonotiendaBinesController@commitMallTransaction');
    Route::get('/webpayplus/mall/monotienda-bines/refund', 'WebpayPlusMallMonotiendaBinesController@showMallRefund');
    Route::post('/webpayplus/mall/monotienda-bines/refund', 'WebpayPlusMallMonotiendaBinesController@refundMallTransaction');
    Route::post('/webpayplus/mall/monotienda-bines/transactionStatus', 'WebpayPlusMallMonotiendaBinesController@getMallTransactionStatus');

    # Webpay Plus Cuotas QR

    Route::get('/webpayplusduesqr', function () {
        return view('webpayplus/mall_index', \App\Support\WebpayPlusMallIndexViewConfig::duesQr());
    });

    Route::get('/webpayplusduesqr/createMall','WebpayPlusMallDuesQrController@createMall');
    Route::post('/webpayplusduesqr/createMall', 'WebpayPlusMallDuesQrController@createdMallTransaction');

    Route::any('/webpayplusduesqr/mallReturnUrl', 'WebpayPlusMallDuesQrController@commitMallTransaction')->name('webpayplusduesqr.commit');

    Route::get('/webpayplusduesqr/mallRefund', 'WebpayPlusMallDuesQrController@showMallRefund');
    Route::post('/webpayplusduesqr/mallRefund', 'WebpayPlusMallDuesQrController@refundMallTransaction');
    Route::post('/webpayplusduesqr/mallTransactionStatus', 'WebpayPlusMallDuesQrController@getMallTransactionStatus');

    # Webpay Plus Mall QR

    Route::get('/webpayplusqr', function () {
        return view('webpayplus/mall_index', \App\Support\WebpayPlusMallIndexViewConfig::qr());
    });

    Route::get('/webpayplusqr/createMall', 'WebpayPlusMallQrController@createMall');
    Route::post('/webpayplusqr/createMall', 'WebpayPlusMallQrController@createdMallTransaction');

    Route::any('/webpayplusqr/mallReturnUrl', 'WebpayPlusMallQrController@commitMallTransaction');

    Route::get('/webpayplusqr/mallRefund', 'WebpayPlusMallQrController@showMallRefund');
    Route::post('/webpayplusqr/mallRefund', 'WebpayPlusMallQrController@refundMallTransaction');
    Route::post('/webpayplusqr/mallTransactionStatus', 'WebpayPlusMallQrController@getMallTransactionStatus');


    # Transaccion Completa
    Route::get('/transaccion_completa', function () {
        return view('transaccion_completa/operations_index', \App\Support\TransaccionCompletaIndexViewConfig::simultaneous());
    });

    Route::get('/transaccion_completa/create', function () {
        return view('transaccion_completa/create');
    });

    Route::post('/transaccion_completa/create', 'TransaccionCompletaController@createTransaction');

    Route::post('/transaccion_completa/installments', 'TransaccionCompletaController@installments');

    Route::get('/transaccion_completa/transaction_commit', function () {
        return view('transaccion_completa/transaction_commit');
    });

    Route::post('/transaccion_completa/transaction_commit', 'TransaccionCompletaController@commit');

    Route::get('/transaccion_completa/transaction_status', function () {
        return view('transaccion_completa/transaction_status');
    });

    Route::post('/transaccion_completa/transaction_status', 'TransaccionCompletaController@status');

    Route::post('/transaccion_completa/refund', 'TransaccionCompletaController@refund');

    # Transacción completa diferido.
    Route::get('/transaccion_completa/diferido', function () {
        return view('transaccion_completa/operations_index', \App\Support\TransaccionCompletaIndexViewConfig::deferred());
    });

    Route::get('/transaccion_completa/diferido/create', function () {
        return view('transaccion_completa/diferido/create', \App\Support\TransaccionCompletaDeferredViewConfig::sdk());
    })->name("completa.diferido.index");

    Route::post('/transaccion_completa/diferido/create', 'TransaccionCompletaDeferredController@createTransaction')->name("completa.deferred.create");

    Route::post('/transaccion_completa/diferido/installments', 'TransaccionCompletaDeferredController@installments')->name("completa.deferred.installments");

    Route::post('/transaccion_completa/diferido/commit', 'TransaccionCompletaDeferredController@commit')->name("completa.deferred.commit");

    Route::post('/transaccion_completa/diferido/capture', 'TransaccionCompletaDeferredController@capture')->name("completa.deferred.capture");

    Route::post('/transaccion_completa/diferido/transaction_status', 'TransaccionCompletaDeferredController@status')->name("completa.deferred.status");

    Route::post('/transaccion_completa/diferido/refund', 'TransaccionCompletaDeferredController@refund')->name("completa.deferred.refund");

    Route::prefix('/transaccion_completa/diferido/1_3')
        ->name('completa.deferred.1_3.')
        ->group(function () {
            Route::get('/', function () {
                return view('transaccion_completa/operations_index', \App\Support\TransaccionCompletaIndexViewConfig::deferred13());
            });

            Route::get('/create', function () {
                return view('transaccion_completa/diferido/create', \App\Support\TransaccionCompletaDeferredViewConfig::api());
            })->name('index');

            Route::post('/create', 'TransaccionCompletaDeferred13Controller@createTransaction')->name('create');

            Route::post('/installments', 'TransaccionCompletaDeferred13Controller@installments')->name('installments');

            Route::post('/commit', 'TransaccionCompletaDeferred13Controller@commit')->name('commit');

            Route::post('/capture', 'TransaccionCompletaDeferred13Controller@capture')->name('capture');

            Route::post('/transaction_status', 'TransaccionCompletaDeferred13Controller@status')->name('status');

            Route::post('/refund', 'TransaccionCompletaDeferred13Controller@refund')->name('refund');
        });

    # Transaccion completa mall
    Route::get('/transaccion_completa/mall', function () {
        return view('transaccion_completa/operations_index', \App\Support\TransaccionCompletaIndexViewConfig::mall());
    });

    // Permite consultar el estado desde un formulario: redirige al GET que recibe el token en la ruta.
    Route::post('/transaccion_completa/mall_status', function (\Illuminate\Http\Request $request) {
        $token = $request->validate(['token' => 'required|string|max:64'])['token'];

        return redirect(url('/transaccion_completa/mall_status/' . rawurlencode($token)));
    });

    Route::get('/transaccion_completa/mall_create', 'TransaccionCompletaMallController@showMallCreate');


    Route::post('/transaccion_completa/mall_create', 'TransaccionCompletaMallController@mallCreate');

    Route::post('/transaccion_completa/mall_installments', 'TransaccionCompletaMallController@mallInstallments');

    Route::get('/transaccion_completa/mall_commit', function () {
        return view('transaccion_completa/mall_commit');
    });

    Route::post('/transaccion_completa/mall_commit', 'TransaccionCompletaMallController@mallCommit');

    Route::get('/transaccion_completa/mall_status/{token}', 'TransaccionCompletaMallController@mallStatus');

    Route::post('/transaccion_completa/mall_refund', 'TransaccionCompletaMallController@mallRefund');

    # Transaccion completa standard brand
    Route::prefix('/transaccion_completa/standard_brand')->group(function () {
        Route::get('/', 'TransaccionCompletaStandardBrandController@index');
        Route::get('/create', 'TransaccionCompletaStandardBrandController@showCreate');
        Route::post('/create', 'TransaccionCompletaStandardBrandController@createTransaction');
        Route::post('/installments', 'TransaccionCompletaStandardBrandController@installments');
        Route::post('/commit', 'TransaccionCompletaStandardBrandController@commit');
        Route::post('/status', 'TransaccionCompletaStandardBrandController@status');
        Route::post('/refund', 'TransaccionCompletaStandardBrandController@refund');
        Route::get('/account-verify', 'TransaccionCompletaStandardBrandController@showAccountVerify');
        Route::post('/account-verify', 'TransaccionCompletaStandardBrandController@accountVerify');
    });

    # Transaccion completa standard brand without cvv
    Route::prefix('/transaccion_completa/standard_brand_without_cvv')->group(function () {
        Route::get('/', 'TransaccionCompletaStandardBrandWithoutCvvController@index');
        Route::get('/create', 'TransaccionCompletaStandardBrandWithoutCvvController@showCreate');
        Route::post('/create', 'TransaccionCompletaStandardBrandWithoutCvvController@createTransaction');
        Route::post('/installments', 'TransaccionCompletaStandardBrandWithoutCvvController@installments');
        Route::post('/commit', 'TransaccionCompletaStandardBrandWithoutCvvController@commit');
        Route::post('/status', 'TransaccionCompletaStandardBrandWithoutCvvController@status');
        Route::post('/refund', 'TransaccionCompletaStandardBrandWithoutCvvController@refund');
        Route::get('/account-verify', 'TransaccionCompletaStandardBrandWithoutCvvController@showAccountVerify');
        Route::post('/account-verify', 'TransaccionCompletaStandardBrandWithoutCvvController@accountVerify');
    });

    # Patpass comercio

    Route::get('/patpass_comercio/create-form', function () {

        return view('patpass_comercio/create_form');
    });
    Route::post('/patpass_comercio/create-form/', 'PatpassComercioController@startTransaction');
    Route::post('/patpass_comercio/returnUrl', 'PatpassComercioController@finishStartTransaction');
    Route::post('/patpass_comercio/status', 'PatpassComercioController@status');
    Route::post('/patpass_comercio/voucherUrl', 'PatpassComercioController@displayVoucher');


    # Webpay Plus Mall diferido
    Route::get('/webpayplus/mall/diferido', function () {
        return view('webpayplus/mall_index', \App\Support\WebpayPlusMallIndexViewConfig::deferred());
    });

    Route::get('/webpayplus/mall/diferido/create', function () {
        return view('webpayplus/mall/diferido/create');
    });
    Route::post('/webpayplus/mall/diferido/create', 'WebpayPlusMallDeferredController@createMallDiferido');

    Route::any('/webpayplus/mall/diferido/returnUrl', 'WebpayPlusMallDeferredController@commitMallDiferido');

    Route::get('/webpayplus/mall/diferido/capture', function () {
        return view('webpayplus/mall/diferido/capture', [
            'childCommerceCodes' => \App\Support\WebpayPlusMallIndexViewConfig::deferred()['childCommerceCodes'],
        ]);
    });
    Route::post('/webpayplus/mall/diferido/capture', 'WebpayPlusMallDeferredController@captureMallDiferido');


    Route::get('/webpayplus/mall/diferido/refund', function () {
        return view('webpayplus/mall/diferido/refund');
    });
    Route::post('/webpayplus/mall/diferido/refund', 'WebpayPlusMallDeferredController@refundMallDiferido');

    Route::post('/webpayplus/mall/diferido/transactionStatus', 'WebpayPlusMallDeferredController@statusMallDiferido');

    # Oneclick Mall

    Route::get('/oneclick', function () {
        return view('oneclick/index');
    });

    Route::get('/oneclick/startInscription', function () {
        return view('oneclick/start_inscription');
    });
    Route::post('/oneclick/startInscription', 'OneclickController@startInscription');

    Route::delete('/oneclick/inscription', 'OneclickController@deleteInscription');
    Route::get('/oneclick/inscription', 'OneclickController@deleteInscription');
    Route::post('/oneclick/inscription', 'OneclickController@deleteInscription');

    Route::any('/oneclick/responseUrl', 'OneclickController@finishInscription');

    Route::get('/oneclick/mall/authorizeTransaction', function () {
        return view('oneclick/authorize_mall');
    });
    Route::post('/oneclick/mall/authorizeTransaction', 'OneclickController@authorizeMall');

    Route::post('/oneclick/mall/transactionStatus', 'OneclickController@transactionStatus');

    Route::post('/oneclick/mall/refund', 'OneclickController@refund');


    # Oneclick Mall - Prueba Cencosud

    Route::prefix('/oneclick/cencosud')->group(function () {
        Route::get('/', function () {
            return view('oneclick/index', ['config' => \App\Support\OneclickIndexViewConfig::cencosud()]);
        });
        Route::get('/startInscription', 'OneclickCencosudController@showStartInscription');
        Route::post('/startInscription', 'OneclickCencosudController@startInscription');
        Route::delete('/inscription', 'OneclickCencosudController@deleteInscription');
        Route::get('/inscription', 'OneclickCencosudController@deleteInscription');
        Route::post('/inscription', 'OneclickCencosudController@deleteInscription');
        Route::any('/responseUrl', 'OneclickCencosudController@finishInscription');
        Route::get('/mall/authorizeTransaction', 'OneclickCencosudController@showAuthorizeMall');
        Route::post('/mall/authorizeTransaction', 'OneclickCencosudController@authorizeMall');
        Route::post('/mall/transactionStatus', 'OneclickCencosudController@transactionStatus');
        Route::post('/mall/refund', 'OneclickCencosudController@refund');
    });

    # Oneclick Mall diferido
    Route::get('/oneclick/diferido', function () {
        return view('oneclick/index', ['config' => \App\Support\OneclickIndexViewConfig::deferred()]);
    });

    Route::get('/oneclick/diferido/startInscription', function () {
        return view('oneclick/mall_diferido/start_inscription');
    });
    Route::post('/oneclick/diferido/startInscription', 'OneclickDeferredController@startInscription');

    Route::delete('/oneclick/diferido/inscription', 'OneclickDeferredController@deleteInscription');
    Route::get('/oneclick/diferido/inscription', 'OneclickDeferredController@deleteInscription');

    Route::any('/oneclick/diferido/responseUrl', 'OneclickDeferredController@finishInscription');

    // Oneclick Diferido autoriza al terminar la inscripción; esta URL lleva a su pantalla intermedia.
    Route::get('/oneclick/mall/diferido/authorizeTransaction', function () {
        return redirect(url('/oneclick/diferido'));
    });
    Route::post('/oneclick/mall/diferido/authorizeTransaction', 'OneclickDeferredController@authorizeMall');

    Route::post('/oneclick/mall/diferido/transaction_status', 'OneclickDeferredController@transactionStatus');

    Route::post('/oneclick/mall/diferido/refund', 'OneclickDeferredController@refund');

    Route::post('/oneclick/mall/diferido/capture', 'OneclickDeferredController@transactionCapture');

    # Oneclick Mall Standard Brand

    Route::prefix('/oneclick/standard_brand')->group(function () {
        Route::get('/', function () {
            return view('oneclick/index', ['config' => \App\Support\OneclickIndexViewConfig::standardBrand()]);
        });
        Route::get('/startInscription', function () {
            return view('oneclick/standard_brand/start_inscription');
        });
        Route::post('/startInscription', 'OneclickStandardBrandController@startInscription');
        Route::delete('/inscription', 'OneclickStandardBrandController@deleteInscription');
        Route::get('/inscription', 'OneclickStandardBrandController@deleteInscription');
        Route::any('/responseUrl', 'OneclickStandardBrandController@finishInscription');
        // La autorización con una inscripción existente vive en /mall/direct-authorize.
        Route::get('/mall/authorizeTransaction', function () {
            return redirect(url('/oneclick/standard_brand/mall/direct-authorize'));
        });
        Route::get('/mall/direct-authorize', 'OneclickStandardBrandController@showDirectAuthorize');
        Route::post('/mall/challenge-popup', 'OneclickStandardBrandController@showChallengePopup');
        Route::post('/mall/authorizeTransaction', 'OneclickStandardBrandController@authorizeMall');
        Route::post('/mall/transactionStatus/poll', 'OneclickStandardBrandController@pollTransactionStatus')->middleware('throttle:30,1');
        Route::post('/mall/transactionStatus', 'OneclickStandardBrandController@transactionStatus');
        Route::post('/mall/refund', 'OneclickStandardBrandController@refund');
    });
});
