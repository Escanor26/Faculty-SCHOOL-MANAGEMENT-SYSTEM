<?php

namespace App\Http\Controllers;

use App\Models\Bulletin;
use Illuminate\Http\Request;

class BulletinController extends Controller
{
    public function index()
    {
        $bulletins = Bulletin::latest()->get();
        return view('bulletin.index', compact('bulletins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,danger'
        ]);

        Bulletin::create($request->all());

        return redirect()->back()->with('success', 'Bulletin posted successfully!');
    }

        public function destroy($id)
    {
        $bulletin = Bulletin::findOrFail($id);
        $bulletin->delete();
        return redirect()->back()->with('success', 'Bulletin deleted successfully!');
    }
}