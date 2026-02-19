<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use App\Models\Topic;
use RealRashid\SweetAlert\Facades\Alert;

class TopicNewsController extends Controller
{
    public function topic(Request $request)
    {
        $query = $request->input('search');
        $topics = Topic::query();

        if ($query) {
            $topics = $topics->where('title', 'like', "%{$query}%");
            if ($topics->count() == 0) {
                Alert::toast('No results found', 'warning');
            }
        }

        $topics = $topics->paginate(10);

        return view('frontend.topic.index', compact('topics'));
    }

    public function news($id)
    {
        $topics = Topic::find($id);
        $news = News::where('topic_id', $id)->latest()->get();
        return view('frontend.news.index', compact('news'));
    }
    public function detail($id)
    {
        $news = News::find($id);
        return view('frontend.news.insidenews', compact('news'));
    }
}
