<?php

namespace App\Http\Controllers;
use GuzzleHttp\Client;

class FacultyConsumerController extends Controller
{
    public function index()
    {
        $client = new Client([
            'base_uri' => env('API_URL'),
        ]);
        try {
  
            $response = $client->get('faculties', [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Bearer ' . env('API_TOKEN'),
                ],
            ]);
            $faculties = json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {        
            return back()->with('error', 'Failed to fetch faculties: ' . $e->getMessage());
        }  
        return view('faculties.index', compact('faculties'));

    }
}
