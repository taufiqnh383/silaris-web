<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GobizController extends Controller
{
    public function redirectToGobiz()
    {
        // Redirect ke URL OAuth Gobiz
        $url = 'https://auth-sandbox.gobiz.co.id/oauth/authorize?' . http_build_query([
            'client_id' => env('GOBIZ_CLIENT_ID'),
            'redirect_uri' => env('GOBIZ_REDIRECT_URI'),
            'response_type' => 'code',
            'scope' => 'basic',
        ]);

        return redirect($url);
    }

    public function handleCallback(Request $request)
    {
        $code = $request->query('code');
        $response = Http::asForm()->post('https://auth-sandbox.gobiz.co.id/oauth/token', [
            'client_id' => env('GOBIZ_CLIENT_ID'),
            'client_secret' => env('GOBIZ_CLIENT_SECRET'),
            'code' => $code,
            'redirect_uri' => env('GOBIZ_REDIRECT_URI'),
            'grant_type' => 'authorization_code',
        ]);

        $accessToken = $response->json()['access_token'];

        // Simpan token akses ke dalam session atau database untuk digunakan nanti
        session(['gobiz_access_token' => $accessToken]);

        return redirect()->route('home');
    }

    public function getBusinessInfo()
    {
        $accessToken = session('gobiz_access_token');

        $response = Http::withToken($accessToken)->get(env('GOBIZ_BASE_URL') . 'business');

        return response()->json($response->json());
    }
}
