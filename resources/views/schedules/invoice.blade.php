<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedules PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 8px;
            border: 1px solid black;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        h2 {
            margin-bottom: 10px;
        }
    </style>
</head>


<div>
    <img src="{{ public_path('logo/bcp.png') }}" style="width: 50px; height: 50px; float: right; margin-right: 10px;" alt="Logo">
    <h2 style="margin-top: 15px;">Weekly Time Table</h2>
</div>
<div>
<p><strong>Name: {{ Auth::check() ? Auth::user()->name : ''}}</strong></p>

    </div>

<table class="table">
    <thead>
        <tr>
            <th>Time</th>
            <th>Monday</th>
            <th>Tuesday</th>
            <th>Wednesday</th>
            <th>Thursday</th>
            <th>Friday</th>
            <th>Saturday</th>
        </tr>
    </thead>
    <tbody>
        @php
            $timeSlots = [
                '06:00 AM - 08:00 AM',
                '08:00 AM - 10:00 AM',
                '10:00 AM - 12:00 PM',
                '12:00 PM - 02:00 PM',
                '02:00 PM - 04:00 PM',
                '04:00 PM - 06:00 PM',
                '06:00 PM - 08:00 PM', 
            ];
        @endphp
        @foreach ($timeSlots as $timeSlot)
            <tr>
                <td>{{ $timeSlot }}</td>
                @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day)
                    <td>
                        @php
                            $scheduleForSlot = $schedules->filter(function ($schedule) use ($timeSlot, $day) {
                                $startEnd = explode(' - ', $timeSlot);
                                $startTime = \Carbon\Carbon::createFromFormat('h:i A', $startEnd[0]);
                                $endTime = \Carbon\Carbon::createFromFormat('h:i A', $startEnd[1]);
                                return $schedule->Day === $day &&
                                    \Carbon\Carbon::createFromFormat('H:i:s', $schedule->Start_time)->between($startTime, $endTime);
                            });
                            
                        @endphp
                        @if ($scheduleForSlot->isNotEmpty())
                            @foreach ($scheduleForSlot as $schedule)
                            <div class="slot" style="background-color: yellow; color: black; padding: 1px; margin-bottom: 2px;">
                                    <strong>Subject: {{ $schedule->Subject }}</strong><br>
                                   Section: {{ $schedule->Section }}<br>
                                    Room: {{ $schedule->Room }}
                                </div>
                            @endforeach
                        @else
                            <span>  </span>
                        @endif
                    </td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
</html>
