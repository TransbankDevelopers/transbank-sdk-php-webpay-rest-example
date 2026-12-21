<?php

namespace App\Http\Controllers;

use Transbank\Webpay\Oneclick;

class OneclickCencosudController extends OneclickController
{
    protected $basePath = '/oneclick/cencosud';

    protected $productTitle = 'Oneclick Mall - Prueba Cencosud';

    public function __construct()
    {
        if (app()->environment('production')) {
            Oneclick::configureForProduction(config('services.transbank.oneclick_mall_cencosud_cc'), config('services.transbank.oneclick_mall_cencosud_api_key'));
        } else {
            Oneclick::configureForTesting();
        }
    }

    protected function childCommerceCode()
    {
        return config('services.transbank.oneclick_mall_cencosud_child_cc');
    }
}
