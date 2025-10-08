<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class cGobiz extends Controller
{

/* controller admin */
public function sample_notifGobiz(Request $request){

    $uri =  "https://api.partner-sandbox.gobiz.co.id/integrations/partner/v1/notification-subscriptions";

    $scope = "gofood:catalog:write gofood:catalog:read gofood:order:write gofood:order:read gofood:outlet:write promo:food_promo:read promo:food_promo:write";

    $responseToken = Http::withHeaders([
        'Authorization' => 'Basic RVZ3b0VCQ2VpYlpzR1l6dzpXS2dTbTFYbmRyQmJXRVM1UTJ3VTE5cmFGc0NQZkR1aw==',
        'Accept' => 'application/json'
    ])->asForm()->post('https://integration-goauth.gojekapi.com/oauth2/token', [
        'grant_type' => 'client_credentials',
        'scope' => $scope
    ]);

    $dataToken = json_decode($responseToken->body(), false);

    // dd($dataToken->access_token);

    $responseNotifikasi = Http::withHeaders([
        'Authorization' => 'Bearer '.$dataToken->access_token,
        'Accept' => 'application/json',
        'Content-Type' => 'application/json'
    ])->post('https://api.partner-sandbox.gobiz.co.id/integrations/partner/v1/notification-subscriptions', [
            'event' => 'gofood.order.awaiting_merchant_acceptance',
            'url' => 'https://ekasir.pijarmulyautama.com/api/sample_notifGobiz',
            'active' => true
        ])->json();

    dd($responseNotifikasi);

    $data =[];
    foreach($responseNotifikasi as $value){
        $cek = $value->success;
        if($cek == 'true'){
            $detail[] = $value->data;
            foreach($detail as $cekd){
                $data[] =[
                    'subscription' => $cekd->subscription
                ];
            }
        }
    }

    dd($responseNotifikasi);

    return $responseNotifikasi;

}

}
