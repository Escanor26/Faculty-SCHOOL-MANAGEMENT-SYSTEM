<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\AnnouncementRecipient;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    /**
     * Display announcements for the logged-in user
     */
    public function index()
    {
        $user = Auth::user();
        $users = User::all();

        if (in_array($user->role, ['Admin', 'Super Admin', 'Secretary'])) {
            $announcements = Announcement::with('recipients.user', 'creator')
                ->where(function($q) {
                    $q->whereNull('expiration_date')
                      ->orWhere('expiration_date', '>=', now());
                })
                ->latest()
                ->get();
        } else {
            $announcements = Announcement::with('recipients.user', 'creator')
                ->where(function($q) use ($user) {
                    $q->whereHas('recipients', function ($q2) use ($user) {
                        $q2->where('user_id', $user->id)
                           ->orWhere('role', $user->role);
                    })
                    ->where(function($q3){
                        $q3->whereNull('expiration_date')
                           ->orWhere('expiration_date', '>=', now());
                    });
                })
                ->latest()
                ->get();
        }

        // Expand recipients for display
        foreach ($announcements as $announcement) {
            $expandedRecipients = collect();

            foreach ($announcement->recipients as $recipient) {
                if ($recipient->role) {
                    $usersWithRole = User::where('role', $recipient->role)->get();
                    $expandedRecipients = $expandedRecipients->merge($usersWithRole);
                } elseif ($recipient->user_id) {
                    $expandedRecipients->push($recipient->user);
                }
            }

            $announcement->expandedRecipients = $expandedRecipients->unique('id');
        }

        return view('announcement', compact('announcements', 'users'));
    }

    /**
     * Store new announcement
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'           => 'required|string|max:255',
            'content'         => 'required|string',
            'image'           => 'nullable|mimes:png,jpg,jpeg,webp',
            'recipients'      => 'required|array',
            'expiration_date' => 'nullable|date|after:today',
        ]);

        $filename = null;
        $path = 'uploads/announcements/';

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move($path, $filename);
        }

        $announcement = Announcement::create([
            'title'           => $request->title,
            'content'         => $request->content,
            'image'           => $filename ? $path . $filename : null,
            'created_by'      => Auth::id(),
            'expiration_date' => $request->expiration_date ?? null,
        ]);

        foreach ($request->recipients as $recipient) {
            if (is_numeric($recipient)) {
                $announcement->recipients()->create(['user_id' => $recipient]);
            } else {
                $announcement->recipients()->create(['role' => $recipient]);
            }
        }

        return redirect()->route('announcement')->with('success', 'Announcement created successfully.');
    }

    /**
     * Update an existing announcement
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'           => 'required|string|max:255',
            'content'         => 'required|string',
            'image'           => 'nullable|mimes:png,jpg,jpeg,webp',
            'recipients'      => 'required|array',
            'expiration_date' => 'nullable|date|after:today',
        ]);

        $announcement = Announcement::findOrFail($id);
        $announcement->title = $request->title;
        $announcement->content = $request->content;
        $announcement->expiration_date = $request->expiration_date ?? null;

        if ($request->hasFile('image')) {
            if ($announcement->image && File::exists($announcement->image)) {
                File::delete($announcement->image);
            }
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $path = 'uploads/announcements/';
            $file->move($path, $filename);
            $announcement->image = $path . $filename;
        }

        $announcement->save();

        // Reset recipients and recreate
        $announcement->recipients()->delete();
        foreach ($request->recipients as $recipient) {
            if (is_numeric($recipient)) {
                $announcement->recipients()->create(['user_id' => $recipient]);
            } else {
                $announcement->recipients()->create(['role' => $recipient]);
            }
        }

        return redirect()->route('announcement')->with('success', 'Announcement updated successfully.');
    }

    /**
     * Delete an announcement
     */
    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);

        if ($announcement->image && File::exists($announcement->image)) {
            File::delete($announcement->image);
        }

        $announcement->delete();

        return redirect()->route('announcement')->with('success', 'Announcement deleted successfully.');
    }
}
