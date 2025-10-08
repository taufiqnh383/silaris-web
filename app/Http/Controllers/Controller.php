<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // GOBIZ
    public function api_client(String $uri, array $data)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.env("API_KEY"),
            'Accept' => 'application/json'
        ])->post(env("API_HOST").$uri, $data);

        if ($response->ok())
            return json_decode($response->body(), false);
        else
            return json_decode("", false);
    }

}
