<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Transbank\Webpay\Options;
use Transbank\Webpay\Oneclick\MallInscription;
use Transbank\Webpay\Oneclick\MallTransaction;
use Transbank\Webpay\Oneclick;

class OneclickController extends Controller
{
    protected $basePath = '/oneclick';

    protected $productTitle = 'Oneclick Mall';

    public function __construct(){
        if (app()->environment('production')) {
            Oneclick::configureForProduction(config('services.transbank.oneclick_mall_cc'), config('services.transbank.oneclick_mall_api_key'));
        } else {
            Oneclick::configureForTesting();
        }
    }

    protected function childCommerceCode()
    {
        return config('services.transbank.oneclick_mall_child_cc');
    }

    protected function viewData(array $data)
    {
        return array_merge([
            'basePath' => $this->basePath,
            'productTitle' => $this->productTitle,
            'childCommerceCode' => $this->childCommerceCode(),
        ], $data);
    }

    public function showStartInscription()
    {
        return view('oneclick/start_inscription', $this->viewData([]));
    }

    public function showAuthorizeMall()
    {
        return view('oneclick/authorize_mall', $this->viewData([]));
    }

    public function startInscription(Request $request)
    {

        session_start();

        $req = $request->except('_token');
        $userName = $req["user_name"];
        $email = $req["email"];
        $responseUrl = $req["response_url"];


        $resp = (new MallInscription)->start($userName, $email, $responseUrl);

        $_SESSION["user_name"] = $userName;
        $_SESSION["email"] = $email;
        return view('oneclick/inscription_successful', $this->viewData(['resp' => $resp, 'req' => $req]));
    }

    public function finishInscription(Request $request)
    {
        session_start();
        $req = $request->except('_token');
        $token = $req["TBK_TOKEN"];

        $resp = (new MallInscription)->finish($token);
        $userName = array_key_exists("user_name", $_SESSION) ? $_SESSION["user_name"] : '';
        return view('oneclick/inscription_finished', $this->viewData(["resp" => $resp, "req" => $req, "username" => $userName]));

    }

    public function authorizeMall(Request $request)
    {
        session_start();
        $req = $request->except('_token');

        $validated = $request->validate([
            'username' => 'required|string',
            'tbk_user' => 'required|string',
            'buy_order' => 'required|string|max:26',
            'details' => 'required|array|min:1',
            'details.*.commerce_code' => 'required|string',
            'details.*.buy_order' => 'required|string|max:26|distinct',
            'details.*.amount' => 'required|integer|min:1',
            'details.*.installments_number' => 'required|integer|min:1|max:6',
        ]);

        $userName = $validated['username'];
        $tbkUser = $validated['tbk_user'];
        $parentBuyOrder = $validated['buy_order'];
        $details = array_values($validated['details']);

        $resp = (new MallTransaction)->authorize($userName, $tbkUser, $parentBuyOrder, $details);

        return view('oneclick/authorized_mall', $this->viewData(["req" => $req, "resp" => $resp]));

    }

    public function transactionStatus(Request $request)
    {
        $req = $request->except('_token');
        $buyOrder = $req["buy_order"];

        $resp = (new MallTransaction)->status($buyOrder);

        return view('oneclick/mall_transaction_status', $this->viewData(["req" => $req, "resp" => $resp]));
    }

    public function refund(Request $request)
    {
        $req = $request->except('_token');
        $buyOrder = $req["parent_buy_order"];
        $childCommerceCode = $req["commerce_code"];
        $childBuyOrder = $req["child_buy_order"];
        $amount = $req["amount"];

        $resp = (new MallTransaction)->refund($buyOrder, $childCommerceCode, $childBuyOrder, $amount);

        return view('oneclick/mall_refund_transaction', $this->viewData(["req" => $req, "resp" => $resp]));
    }

    public function deleteInscription(Request $request)
    {
        $req = $request->except('_token');
        $tbkUser = $req["tbk_user"];
        $userName = $req["user_name"];

        $resp = (new MallInscription)->delete($tbkUser, $userName);
        return view('oneclick/mall_inscription_deleted', $this->viewData(["req" => $req, "resp" => $resp]));
    }



}
