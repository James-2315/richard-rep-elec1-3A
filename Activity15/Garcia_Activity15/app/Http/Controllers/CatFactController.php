<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class CatFactController extends Controller
{
    public function random()
    {
        $response = Http::get('https://catfact.ninja/fact');

        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json(['error' => 'Unable to fetch cat fact'], 400);
    }

    public function showPage()
    {
        $response = Http::get('https://catfact.ninja/fact');

        if ($response->successful()) {
            $fact = $response['fact'];
        } else {
            $fact = 'Failed to load cat fact.';
        }

        return view('catfact.show', compact('fact'));
    }

}
