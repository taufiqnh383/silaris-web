<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GobizController extends Controller
{
    public function redirectToGoBiz()
    {
        $client = new Client();
        $response = $client->post('https://api.partner-sandbox.gobiz.co.id/oauth/token', [
            'form_params' => [
                'grant_type' => 'client_credentials',
                'client_id' => env('GOBIZ_CLIENT_ID'),
                'client_secret' => env('GOBIZ_CLIENT_SECRET'),
            ]
        ]);

        $data = json_decode($response->getBody()->getContents());
        return response()->json($data);
    }

    public function callback(Request $request)
    {
        // Proses callback dari GoBiz (misalnya token atau error)
        $code = $request->get('code');
        if ($code) {
            $client = new Client();
            $response = $client->post('https://api.partner-sandbox.gobiz.co.id/oauth/token', [
                'form_params' => [
                    'grant_type' => 'authorization_code',
                    'client_id' => env('GOBIZ_CLIENT_ID'),
                    'client_secret' => env('GOBIZ_CLIENT_SECRET'),
                    'redirect_uri' => env('GOBIZ_REDIRECT_URI'),
                    'code' => $code
                ]
            ]);

            $data = json_decode($response->getBody()->getContents());
            return response()->json($data);
        }
    }

}
