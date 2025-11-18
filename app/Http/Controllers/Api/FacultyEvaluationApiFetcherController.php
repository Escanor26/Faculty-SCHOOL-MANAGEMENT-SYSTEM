<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class FacultyEvaluationApiFetcherController extends Controller
{
    protected $client;

    public function __construct()
    {
        // The base_uri is now the root of your API, remove the endpoint from .env if needed
        $this->client = new Client([
            'base_uri' => 'https://pmed.bestlink-sms.com/api/', // keep base URL
        ]);
    }

    public function index(Request $request)
    {
        try {
            $response = $this->client->get('faculty-evaluations', [ // endpoint appended here
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . env('PMED_API_TOKEN'), // no quotes
                ],
                'query' => $request->only('employeeID', 'page'),
            ]);

            $result = json_decode($response->getBody()->getContents(), true);
            $evaluations = $result['data'] ?? $result;

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to fetch evaluations: ' . $e->getMessage());
        }

        return view('faculty-evaluations.index', compact('evaluations'));
    }
}
