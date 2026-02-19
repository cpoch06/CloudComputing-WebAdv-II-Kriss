<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Topic;
use RealRashid\SweetAlert\Facades\Alert;
class TopicController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view topic')->only('index');
        $this->middleware('permission:create topic')->only('store', 'create');
        $this->middleware('permission:update topic')->only('edit', 'update');
        $this->middleware('permission:delete topic')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->has('search')) {
            $topics = Topic::where('title', 'like', "%" . $request->search . "%")->paginate(10);
            if ($topics->isEmpty()) {
                Alert::toast('No results found', 'warning');
            }
            return view('Admin.topic.index', compact('topics'));
        }

        $topics = Topic::paginate(10);
        return view('Admin.topic.index', compact('topics'));
    }

    /**
     * Show the form for creating a new resource.
     */

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $topics = $request->all();
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/topics', $filename);
            $topics['image'] = $filename;
        }
        Topic::create($topics);
        Alert::toast('Topic added', 'success');
        return redirect()->route('topics.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $topic = Topic::findOrFail($id);
        return view('Admin.topic.edit',compact('topic'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $topics = $request->all();
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/topics', $filename);
            $topics['image'] = $filename;
        }
        Topic::findOrFail($id)->update($topics);
        Alert::toast('Topic updated', 'success');
        return redirect()->route('topics.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Topic::findOrFail($id)->delete();
        Alert::toast('Topic deleted', 'success');
        return redirect()->route('topics.index');
    }
}
