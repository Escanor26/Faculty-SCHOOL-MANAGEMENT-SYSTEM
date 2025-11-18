<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Jenssegers\Agent\Agent;

class FacultyController extends Controller
{
    // Show active faculty
public function index(Request $request)
{
    $currentUser = auth()->user();
    if (!$currentUser) return redirect()->route('login');

    // Role-based visibility - Hide Super Admin accounts from table
    if ($currentUser->role === 'Super Admin') {
        // Show all users except Super Admin
        $query = User::where('role', '!=', 'Super Admin');
    } elseif ($currentUser->role === 'Admin') {
        $query = User::whereIn('role', ['Supervisor', 'Secretary', 'Faculty']);
    } elseif (in_array($currentUser->role, ['Secretary', 'Supervisor'])) {
        $query = User::where('role', 'Faculty');
    } else {
        $query = User::where('id', $currentUser->id);
    }

    // Filters
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(fn($q) => $q->where('name', 'LIKE', "%{$search}%")
                                   ->orWhere('employeeID', 'LIKE', "%{$search}%"));
    }
    if ($request->filled('filter_specialization')) $query->where('specialization', $request->filter_specialization);
    if ($request->filled('filter_status')) $query->where('status', $request->filter_status);
    if ($request->filled('filter_gender')) $query->where('gender', $request->filter_gender);

    $Teacher = $query
        ->orderBy('employeeID')
        ->paginate(12)
        ->withQueryString();

    return view('faculty', compact('Teacher'));
}

    // Show resigned faculty
    public function archived(Request $request)
    {
        $currentUser = auth()->user();
        if (!$currentUser) return redirect()->route('login');

        if (!in_array($currentUser->role, ['Super Admin','Admin','Secretary','Supervisor'])) {
            return redirect()->route('faculty')->with('warning','You are not authorized to view resigned faculty.');
        }

        $query = User::where('role','Faculty')->where('status','Resign');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('name','LIKE',"%{$search}%")
                                       ->orWhere('employeeID','LIKE',"%{$search}%"));
        }
        if ($request->filled('filter_specialization')) $query->where('specialization',$request->filter_specialization);
        if ($request->filled('filter_gender')) $query->where('gender',$request->filter_gender);

        $Teacher = $query->orderBy('employeeID')->paginate(10)->withQueryString();

        return view('faculty-archived', compact('Teacher'));
    }

    // Store new faculty
    public function store(Request $request)
    {
        $currentUser = auth()->user();
        if (!$currentUser) return redirect()->route('login');

        // Handle role assignment based on current user's role
        $selectedRole = $request->role;
        if (in_array($currentUser->role, ['Secretary', 'Supervisor'])) {
            $selectedRole = 'Faculty';
            $request->merge(['role' => 'Faculty']); // Update the request object
        } elseif ($currentUser->role === 'Admin' && $request->role === 'Super Admin') {
            return redirect()->route('faculty')->with('error', 'You are not authorized to create Super Admin accounts.');
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'contact' => 'required|string|max:255|unique:users',
            'gender' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'password' => ['required','confirmed', Rules\Password::defaults()],
        ];

        if (!in_array($selectedRole, ['Admin', 'Secretary', 'Supervisor'])) {
            $rules = array_merge($rules, [
                'department' => 'required|string|max:255',
                'year_level' => 'nullable|string|max:255',
                'specialization' => 'required|string|max:255',
            ]);
        }

        $request->validate($rules);

        // Auto-generate EmployeeID if Faculty
        $employeeID = null;
        if ($selectedRole === 'Faculty') {
            $maxFacId = User::where('role', 'Faculty')
                ->where('employeeID', 'LIKE', 'FAC%')
                ->pluck('employeeID')
                ->map(fn($id) => preg_match('/FAC(\d+)/', $id, $m) ? (int)$m[1] : null)
                ->filter()
                ->max();
            $employeeID = 'FAC' . ($maxFacId ? $maxFacId + 1 : 10001);
        }

        $userData = array_merge(
            $request->only(['name','email','contact','gender','role','department','year_level','specialization','position','status']),
            ['employeeID' => $employeeID, 'password' => Hash::make($request->password)]
        );

        $newUser = User::create($userData);

        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());
        $browser = $agent->browser() . ' ' . $agent->version($agent->browser());

        activity()
            ->performedOn($newUser)
            ->causedBy($currentUser)
            ->withProperties([
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'browser' => $browser,
                'new' => ['name' => $newUser->name, 'email' => $newUser->email],
            ])
            ->log('Created new ' . strtolower($selectedRole) . ' account');

        return redirect()->route('faculty')->with('success', 'Faculty created successfully!');
    }

    // Update faculty
    public function update(Request $request, User $user)
    {
        $oldData = $user->only(['role','department','year_level','specialization','position','status']);

        $request->validate([
            'role' => 'sometimes|string|max:255',
            'department' => 'sometimes|string|max:255',
            'year_level' => 'nullable|string|max:255',
            'specialization' => 'sometimes|string|max:255',
            'position' => 'sometimes|string|max:255',
            'status' => 'sometimes|string|max:255',
        ]);

        $user->update($request->only(['role','department','year_level','specialization','position','status']));
        $newData = $user->only(['role','department','year_level','specialization','position','status']);

        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());
        $browser = $agent->browser() . ' ' . $agent->version($agent->browser());

        activity()
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'browser' => $browser,
                'old' => $oldData,
                'new' => $newData,
            ])
            ->log('Updated faculty account');

        return redirect()->route('faculty')->with('success','User updated successfully!');
    }

    // Resign faculty
    public function archive(User $user, Request $request)
    {
        if ($user->status === 'Resign') return back()->with('warning','Faculty already resigned.');

        $oldStatus = $user->status;
        $user->update(['status'=>'Resign']);

        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());
        $browser = $agent->browser() . ' ' . $agent->version($agent->browser());

        activity()
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'browser' => $browser,
                'old_status' => $oldStatus,
                'new_status' => 'Resign',
            ])
            ->log('Resigned faculty account');

        return redirect()->route('faculty')->with('success','Faculty resigned successfully!');
    }

    // Restore faculty
    public function restore(User $user, Request $request)
    {
        if ($user->status === 'Active') return back()->with('warning','Faculty is already active.');

        $oldStatus = $user->status;
        $user->update(['status'=>'Active']);

        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());
        $browser = $agent->browser() . ' ' . $agent->version($agent->browser());

        activity()
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'browser' => $browser,
                'old_status' => $oldStatus,
                'new_status' => 'Active',
            ])
            ->log('Restored faculty account');

        return redirect()->route('faculty')->with('success','Faculty restored successfully!');
    }
}