<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client;

class StudentApiController extends Controller
{
  protected $client;

      public function __construct()
    {
        $this->client = new Client([
            'base_uri' => env('API_URL'),
        ]);
    }

    public function fetchStudents()
    {
        try {
            $response = $this->client->get('students', [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Bearer ' . env('API_TOKEN'),
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            return collect($result['data'] ?? $result);
        } catch (\Exception $e) {
            return collect();
        }
    }
    public function sectionsFromApi()
    {
        try {
            $response = $this->client->get('students', [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Bearer ' . env('API_TOKEN'),
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);
            $students = $result['data'] ?? $result;


            $sections = collect($students)
                ->pluck('section')   
                ->filter()
                ->unique()
                ->values();

            return $sections;

        } catch (\Exception $e) {
            return collect(); 
            
        }
    }

    public function index()
    {
        return $this->fetchFromApi('students', 'students.index');
    }

    public function college()
    {
        return $this->fetchFromApi('students/college', 'students.college');
    }

    public function seniorHigh()
    {
        return $this->fetchFromApi('students/senior-high', 'students.senior-high');
    }

    private function fetchFromApi($endpoint, $view)
    {
        try {
            $response = $this->client->get($endpoint, [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Bearer ' . env('API_TOKEN'),
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

         
            $students = $result['data'] ?? $result;

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to fetch students: ' . $e->getMessage());
        }

        return view($view, compact('students'));
    }

    public function sections()
    {
        try {
            $response = $this->client->get('sections', [ 
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Bearer ' . env('API_TOKEN'),
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);
            $sections = $result['data'] ?? $result;

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to fetch sections: ' . $e->getMessage());
        }

        return $sections;
}
}