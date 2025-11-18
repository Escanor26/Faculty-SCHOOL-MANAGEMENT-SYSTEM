<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use Jenssegers\Agent\Agent;
use Barryvdh\DomPDF\Facade\Pdf;

class ScheduleController extends Controller
{
    public function index()
    {
        // Return all faculty users and all schedules regardless of the current user's department
        $users = User::where('role', 'Faculty')->get();
        $schedules = Schedule::with('user')->get();

        $sections = app(\App\Http\Controllers\Api\StudentApiController::class)->sectionsFromApi();

        return view('schedule', compact('users', 'schedules', 'sections'));
    }
        public function create()
    {
        $users = User::all();
        return view('schedule.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'Code' => 'required|string',
            'Subject' => 'required|string',
            'Section' => 'required|string',
            'Day' => 'required|string',
            'Start_time' => 'required',
            'End_time' => 'required',
            'Room' => 'required|string',
        ]);

        $schedule = Schedule::create($request->all());

        $assignedUser = User::find($request->user_id);

    $agent = new Agent();
    $agent->setUserAgent($request->userAgent());

        $browser = $agent->browser() . ' ' . $agent->version($agent->browser());
        $oldData = $schedule->toArray();


        activity()
            ->causedBy(auth()->user()) 
            ->performedOn($schedule)
            ->withProperties([
                'created_by' => [
                    'name' => auth()->user()->name,
                    
                ],
                'assigned_to' => [
                    'name' => $assignedUser->name,
                    
                ],
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'browser' => $browser,
            ])
            ->log('Created a schedule');

        return redirect()->route('schedule')->with('success', 'Schedule created successfully.');
    }


    public function show($userId)
    {
        $user = User::findOrFail($userId);
        $schedules = Schedule::where('user_id', $user->id)
            ->orderByRaw("FIELD(Day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')")
            ->orderBy('Start_time')
            ->get();
        return view('schedule.show', compact('user', 'schedules'));
    }

    public function edit(Schedule $schedule)
    {
        $users = User::all();
        return view('schedule.edit', compact('schedule', 'users'));
    }

 public function update(Request $request, Schedule $schedule)
{
    $request->validate([
        'user_id',
        'Code',
        'Subject',
        'Section',
        'Day',
        'Start_time',
        'End_time', 
        'Room',
    ]);
    
 $agent = new Agent();
$agent->setUserAgent($request->userAgent());

    $browser = $agent->browser() . ' ' . $agent->version($agent->browser());
    $oldData = $schedule->toArray();
    $schedule->update($request->all());

    activity()
        ->causedBy(auth()->user())
        ->performedOn($schedule)
        ->withProperties([
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'browser' => $browser,
            'old' => $oldData,
            'new' => $schedule->toArray()
        ])
        ->log('Updated a schedule');

    return redirect()->route('schedule')->with('success', 'Schedule updated successfully.');
}

 public function destroy(Schedule $schedule)
{
    $scheduleData = $schedule->toArray();
    $schedule->delete();

    activity()
        ->causedBy(auth()->user())
        ->withProperties($scheduleData)
        ->log('Deleted a schedule');

    return redirect()->route('schedule')->with('success', 'Schedule deleted successfully.');
}


    public function print_pdf($userId)
    {
        $user = User::findOrFail($userId);
        $schedules = Schedule::where('user_id', $user->id)
            ->orderByRaw("FIELD(Day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')")
            ->orderBy('Start_time')
            ->get();

        if ($schedules->isEmpty()) {
            return redirect()->route('schedule')->with('error', 'No schedule found.');
        }

      
        $pdf = Pdf::loadView('schedules.invoice', compact('schedules'))->setPaper('a4', 'landscape');

        return $pdf->download('my_schedules.pdf');
    }

    
}