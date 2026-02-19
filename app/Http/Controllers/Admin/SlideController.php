<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class SlideController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view slide')->only('index');
        $this->middleware('permission:create slide')->only('store', 'create');
        $this->middleware('permission:update slide')->only('edit', 'update');
        $this->middleware('permission:delete slide')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $slides = Slide::paginate(10);
        if ($request->has('search')) {
            $slides = Slide::where('title', 'like', "%{$request->search}%")->paginate(10);
            if ($slides->isEmpty()) {
                Alert::toast('No results found', 'warning');
            }
            return view('Admin.slide.index', compact('slides'));
        }
        return view('Admin.slide.index', compact('slides'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $slides = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'image' => 'required|image',
        ]);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/slides', $filename);
            $slides['image'] = $filename;
        }
        Slide::create($slides);
        Alert::toast('Slide added', 'success');
        return redirect()->route('slides.index')->with('success', 'Slide created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $slide = Slide::findOrFail($id);
        return view('Admin.slide.edit', compact('slide'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $slides = Slide::findOrFail($id);

        $slides->title = $request->title;
        $slides->description = $request->description;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/slides', $filename); 
            $slides->image = $filename;
        }

        $slides->save();
        Alert::toast('Slide updated', 'success');
        return redirect()->route('slides.index')->with('success', 'Slide updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $slide = Slide::findOrFail($id);
        $slide->delete();
        Alert::toast('Slide deleted', 'success');
        return redirect()->route('slides.index');
    }
}
