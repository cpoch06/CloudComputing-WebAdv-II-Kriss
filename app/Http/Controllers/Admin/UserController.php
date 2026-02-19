<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointments;
use App\Models\Speciality;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $patients = User::whereHas('appointments', function ($query) {
            $query->where('status', 'processing')
                  ->where('doctor_id', auth()->id());
        })->with(['appointments' => function ($query) {
            $query->where('status', 'processing') // Ensure only processing appointments are fetched
                  ->where('doctor_id', auth()->id()) // Ensure only appointments for the authenticated doctor are fetched
                  ->orderBy('created_at', 'desc'); // Sort by the most recent appointment
        }])->get();

        return view('Admin.user.index', compact('patients'));
    }


    /**
     * Show the form for editing the specified resource.
     */

    public function edit($id)
    {
        $patient = User::findOrFail($id);

        return view('Admin.user.edit', compact('patient'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update($request->all());
        $user->syncRoles($request->role);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }
}
