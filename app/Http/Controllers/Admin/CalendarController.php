<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointments;

class CalendarController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __construct()
    {
        $this->middleware('permission:view calendar')->only('index');
    }
    public function index()
    {
        $events = [];

        $appointments = Appointments::where('doctor_id',auth()->id())->with(['user', 'doctor'])->get();

        foreach ($appointments as $appointment) {
            $events[] = [
                'title' => "<b>Patient:</b> " . $appointment->user->name . " <br> <b>Doctor:</b> " . $appointment->doctor->name . " <br> <b>Status:</b> " . $appointment->status,
                'start' => $appointment->start_time,
                'end' => $appointment->end_time,
            ];
        }

        return view('Admin.calendar', compact('events'));
    }
}
