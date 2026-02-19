<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Speciality;
use RealRashid\SweetAlert\Facades\Alert;

class SpecialityController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view speciality')->only('index');
        $this->middleware('permission:create speciality')->only('store', 'create');
        $this->middleware('permission:update speciality')->only('edit', 'update');
        $this->middleware('permission:delete speciality')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->has('search')) {
            $specialities = Speciality::where('name', 'like', "%{$request->search}%")->paginate(10);
            if ($specialities->isEmpty()) {
                Alert::toast('No results found', 'warning');
            }
            return view('admin.speciality.index', compact('specialities'));
        }
        $specialities = Speciality::paginate(10);
        return view('admin.speciality.index', compact('specialities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $specialities = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        Speciality::create($specialities);
        Alert::toast('Speciality added', 'success');
        return redirect()->route('specialities.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $specialities = Speciality::find($id);
        return view('admin.speciality.edit', compact('specialities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $specialities = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        Speciality::find($id)->update($specialities);
        return redirect()->route('specialities.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Speciality::destroy($id);
        return redirect()->route('specialities.index');
    }
}
