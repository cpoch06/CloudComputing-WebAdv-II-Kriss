<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Suggestion;
use RealRashid\SweetAlert\Facades\Alert;

class SuggestionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view suggestion')->only('adminIndex');
        $this->middleware('permission:update suggestion')->only('edit', 'update');
        $this->middleware('permission:delete suggestion')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function adminIndex()
    {
        $suggestions = Suggestion::all();
        return view('admin.suggestion.index', compact('suggestions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('frontend.suggestion.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $suggestion = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);
        $suggestion['is_resolved'] = false;
        Suggestion::create($suggestion);
        Alert::toast('Your Suggestion as been submited!','success');
        return redirect()->route('suggestion.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $suggestions = Suggestion::find($id);
        return view('admin.suggestion.edit', compact('suggestions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $suggestions = Suggestion::find($id);
        $suggestions->is_resolved = $request->is_resolved;
        $suggestions->update($request->all());

        Alert::toast('Suggestion has been updated!','success');
        return redirect()->route('suggestion.adminIndex');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $suggestion = Suggestion::find($id);
        $suggestion->delete();
        Alert::toast('Suggestion has been deleted!','success');
        return redirect()->route('suggestion.adminIndex');
    }
}
