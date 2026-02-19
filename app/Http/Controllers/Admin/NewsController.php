<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use DOMDocument;
use Illuminate\Support\Facades\File;
use App\Models\Topic;
use RealRashid\SweetAlert\Facades\Alert;

class NewsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view news')->only('index');
        $this->middleware('permission:create news')->only('store', 'create');
        $this->middleware('permission:update news')->only('edit', 'update');
        $this->middleware('permission:delete news')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $news = News::paginate(10);
        return view('Admin.news.index', compact('news'));
    }
    public function create()
    {
        $topics = Topic::all();
        return view('Admin.news.create', compact('topics'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $description = $request->description;

        $dom = new DOMDocument();
        $dom->loadHTML($description, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NOERROR);

        $images = $dom->getElementsByTagName('img');
        foreach ($images as $key => $img) {
            $src = $img->getAttribute('src');
            if (strpos($src, 'data:image') === 0) {
                // Base64 encoded image
                $srcParts = explode(';', $src);
                if (isset($srcParts[1])) {
                    $data = base64_decode(explode(',', $srcParts[1])[1]);
                    $image_name = time() . $key . '.png';
                    $image_path = public_path('upload/' . $image_name);

                    // Ensure directory exists
                    if (!file_exists(public_path('upload'))) {
                        mkdir(public_path('upload'), 0755, true);
                    }

                    file_put_contents($image_path, $data);
                    $img->removeAttribute('src');
                    $img->setAttribute('src', asset('upload/' . $image_name));
                }
            }
        }
        $description = $dom->saveHTML();

        $newsImage = $this->processAndStoreImage($request);
        News::create([
            'topic_id' => $request->topic_id,
            'image' => $newsImage,
            'title' => $request->title,
            'description' => $description,
            'author' => auth()->user()->name,
        ]);
        Alert::toast('News added', 'success');
        return redirect()->route('news.index')->with('success', 'News created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $news = News::findOrFail($id);
        return view('Admin.news.view', compact('news'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $news = News::findOrFail($id);
        $topics = Topic::all();
        return view('Admin.news.edit', compact('news', 'topics'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);
        $description = $request->description;

        $dom = new DOMDocument();
        $dom->loadHTML($description, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NOERROR);

        $images = $dom->getElementsByTagName('img');
        foreach ($images as $key => $img) {
            $src = $img->getAttribute('src');
            if (strpos($src, 'data:image') === 0) {
                // Base64 encoded image
                $srcParts = explode(';', $src);
                if (isset($srcParts[1])) {
                    $data = base64_decode(explode(',', $srcParts[1])[1]);
                    $image_name = time() . $key . '.png';
                    $image_path = public_path('upload/' . $image_name);

                    // Ensure directory exists
                    if (!file_exists(public_path('upload'))) {
                        mkdir(public_path('upload'), 0755, true);
                    }

                    file_put_contents($image_path, $data);
                    $img->removeAttribute('src');
                    $img->setAttribute('src', asset('upload/' . $image_name));
                }
            }
        }
        $description = $dom->saveHTML();
        $newsImage = $this->processAndStoreImage($request);
        $news->update([
            'topic_id' => $request->topic_id,
            'image' => $newsImage,
            'title' => $request->title,
            'description' => $description,
            'author' => auth()->user()->name,
        ]);
        Alert::toast('News updated', 'success');
        return redirect()->route('news.index')->with('success', 'News updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $news = News::find($id);
        if ($news) {
            $this->deleteAssociatedImages($news->description);
            $news->delete();
            Alert::toast('News deleted', 'success');
        } else {
            Alert::toast('News not found', 'error');
        }
        return back();
    }


    private function processAndStoreImage($request)
    {
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/news', $filename);
            return $filename;
        }

        return null;
    }

    /**
     * Delete associated images.
     */
    private function deleteAssociatedImages($description)
    {
        $dom = new DOMDocument();
        $dom->loadHTML($description, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NOERROR);
        $images = $dom->getElementsByTagName('img');

        foreach ($images as $img) {
            $path = public_path($img->getAttribute('src'));
            if (File::exists($path)) {
                File::delete($path);
            }
        }
    }
}
