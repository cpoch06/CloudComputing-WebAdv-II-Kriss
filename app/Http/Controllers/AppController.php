<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointments;
use App\Models\User;
use RealRashid\SweetAlert\Facades\Alert;
use App\Helpers\ScheduleHelper;
use App\Models\Speciality;

class AppController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view appointment')->only('adminIndex');
        $this->middleware('permission:update appointment')->only('edit', 'update');
        $this->middleware('permission:delete appointment')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function userIndex()
    {
        $appointments = Appointments::where('user_id', auth()->user()->id)->get();
        return view('frontend.appointment.history', compact('appointments'));
    }
    public function cancel($id)
    {
        $appointment = Appointments::findOrFail($id);

        // Change the status to canceled
        $appointment->status = 'canceled';
        $appointment->save();

        Alert::toast('Success', 'Appointment canceled successfully.');

        return redirect()->route('appointment.userIndex');
    }


    public function adminIndex()
    {
        $appointments = Appointments::where('doctor_id', auth()->id())->with('user', 'doctor')->paginate(10);

        return view('Admin.appointment.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $doctors = User::role('doctor')->with('speciality')->get();
        $appointments = Appointments::all();
        $specialties = Speciality::all();
        return view('frontend.appointment.index', compact('doctors', 'appointments', 'specialties'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input data
        $validated = $request->validate([
            'doctor_id' => 'required',
            'start_time' => 'required|date|after_or_equal:today',
            'end_time' => 'required|date|after:start_time',
            'description' => 'nullable|string',
        ]);

        // Check if there are any existing appointments for the same doctor at the same time
        $existingAppointment = Appointments::where('doctor_id', $validated['doctor_id'])
            ->where('start_time', '<=', $validated['end_time'])
            ->where('end_time', '>=', $validated['start_time'])
            ->exists();

        if ($existingAppointment) {
            Alert::error('Failed', 'This doctor is not available at the selected time.');
            return back()->withInput();
        }

        // Calculate the duration of the appointment
        $start_time = new \DateTime($validated['start_time']);
        $end_time = new \DateTime($validated['end_time']);
        $interval = $start_time->diff($end_time);

        // Check if the duration exceeds 3 hours
        if ($interval->h > 3 || ($interval->h == 3 && $interval->i > 0)) {
            Alert::error('Failed', 'You cannot book an appointment for more than 3 hours.');
            return back()->withInput();
        }

        // Save the appointment
        $validated['user_id'] = auth()->user()->id;
        Appointments::create($validated);
        Alert::success('Booking Success', 'Please wait for the doctor to confirm your appointment.');
        return redirect()->route('appointment.create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $appointments = Appointments::find($id);
        return view('Admin.appointment.edit', compact('appointments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $appointments = $request->all();
        $appointments['status'] = $request->status;
        Appointments::findOrFail($id)->update($appointments);
        Alert::toast('Status updated', 'success');
        return redirect()->route('appointment.adminIndex');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Appointments::find($id)->delete();
        Alert::toast('Appointment deleted', 'success');
        return redirect()->route('appointment.adminIndex');
    }
    // App/Http/Controllers/AppController.php

    public function getAvailableSlots(Request $request)
    {
        $doctorId = $request->query('doctor_id');
        $date = $request->query('date', date('Y-m-d')); // Default to current date if not provided

        // Find the doctor's appointments on the selected date
        $appointments = Appointments::where('doctor_id', $doctorId)
            ->whereDate('start_time', $date)
            ->get();

        // Define the time slots for a working day (e.g., 9 AM to 5 PM)
        $timeSlots = ScheduleHelper::generateTimeSlots('08:00', '17:00', 60); // 60-minute slots

        // Prepare lists for available and unavailable slots
        $availableSlots = [];
        $unavailableSlots = [];

        foreach ($timeSlots as $slot) {
            $slotStart = new \DateTime($slot['start']);
            $slotEnd = new \DateTime($slot['end']);

            // Check if the slot overlaps with any existing appointment
            $isAvailable = true;
            foreach ($appointments as $appointment) {
                $start = new \DateTime($appointment->start_time);
                $end = new \DateTime($appointment->end_time);

                if ($slotStart < $end && $slotEnd > $start) {
                    $isAvailable = false;
                    break;
                }
            }

            if ($isAvailable) {
                $availableSlots[] = $slot;
            } else {
                $unavailableSlots[] = $slot;
            }
        }

        return response()->json([
            'availableSlots' => $availableSlots,
            'unavailableSlots' => $unavailableSlots
        ]);
    }
    public function getDoctorsBySpecialty(Request $request)
    {
        $doctors = User::with('speciality')->role('doctor')->where('speciality_id', $request->specialty_id)->get();
        return response()->json(['doctors' => $doctors]);
    }


}
