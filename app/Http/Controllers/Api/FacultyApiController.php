<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Jenssegers\Agent\Agent;

class FacultyApiController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'Faculty');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('employeeID', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('filter_specialization')) {
            $query->where('specialization', $request->input('filter_specialization'));
        }
        if ($request->filled('filter_status')) {
            $query->where('status', $request->input('filter_status'));
        }
        if ($request->filled('filter_gender')) {
            $query->where('gender', $request->input('filter_gender'));
        }

        $faculties = $query
            ->orderByRaw("FIELD(status, 'FullTime', 'PartTime', 'Active', 'Archived')")
            ->orderBy('name')
            ->get();

        return response()->json($faculties);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'contact' => ['required', 'string', 'max:255', 'unique:users'],
            'gender' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:255'],
            'year_level' => ['nullable', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $maxFacId = User::where('role', 'Faculty')
            ->where('employeeID', 'LIKE', 'FAC%')
            ->pluck('employeeID')
            ->map(fn($id) => preg_match('/FAC(\d+)/', $id, $matches) ? (int)$matches[1] : null)
            ->filter()
            ->max();

        $employeeID = 'FAC' . ($maxFacId ? $maxFacId + 1 : 10001);

        $faculty = User::create([
            'employeeID' => $employeeID,
            'name' => $request->name,
            'email' => $request->email,
            'contact' => $request->contact,
            'gender' => $request->gender,
            'role' => 'Faculty',
            'department' => $request->department,
            'year_level' => $request->year_level,
            'specialization' => $request->specialization,
            'position' => $request->position,
            'status' => $request->status,
            'password' => Hash::make($request->password),
        ]);

        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());
        activity()
            ->performedOn($faculty)
            ->causedBy(auth()->user())
            ->withProperties([
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'browser' => $agent->browser() . ' ' . $agent->version($agent->browser()),
                'new' => $faculty->only(['name','email','employeeID']),
            ])
            ->log('Created new faculty account');

        return response()->json($faculty, 201);
    }

    public function show(User $user)
    {
        return response()->json($user);
    }


    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'department' => ['sometimes', 'string', 'max:255'],
            'year_level' => ['nullable', 'string', 'max:255'],
            'specialization' => ['sometimes', 'string', 'max:255'],
            'position' => ['sometimes', 'string', 'max:255'],
            'status' => ['sometimes', 'string', 'max:255'],
        ]);

        $oldData = $user->only(array_keys($validated));

        $user->update($validated);

        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());
        activity()
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'browser' => $agent->browser() . ' ' . $agent->version($agent->browser()),
                'old' => $oldData,
                'new' => $user->only(array_keys($validated)),
            ])
            ->log('Updated faculty account');

        return response()->json($user);
    }

    public function archive(User $user, Request $request)
    {
        if ($user->status === 'Archived') {
            return response()->json(['message' => 'Faculty already archived'], 400);
        }

        $oldStatus = $user->status;
        $user->update(['status' => 'Archived']);

        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());
        activity()
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'browser' => $agent->browser() . ' ' . $agent->version($agent->browser()),
                'old_status' => $oldStatus,
                'new_status' => 'Archived',
            ])
            ->log('Archived faculty account');

        return response()->json(['message' => 'Faculty archived successfully']);
    }

    public function restore(User $user, Request $request)
    {
        if ($user->status === 'Active') {
            return response()->json(['message' => 'Faculty already active'], 400);
        }

        $oldStatus = $user->status;
        $user->update(['status' => 'Active']);

        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());
        activity()
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'browser' => $agent->browser() . ' ' . $agent->version($agent->browser()),
                'old_status' => $oldStatus,
                'new_status' => 'Active',
            ])
            ->log('Restored faculty account');

        return response()->json(['message' => 'Faculty restored successfully']);
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'Faculty deleted']);
    }
}
