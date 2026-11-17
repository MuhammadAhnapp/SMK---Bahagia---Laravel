<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $cat = $request->query('kategori');
        $query = News::published();
        if ($cat && in_array($cat, News::CATEGORIES, true)) {
            $query->where('category', $cat);
        } else {
            $cat = null;
        }

        return view('news.index', ['items' => $query->paginate(9)->withQueryString(), 'cat' => $cat]);
    }

    public function show(News $news)
    {
        abort_unless($news->is_published && (!$news->published_at || $news->published_at->isPast()), 404);

        return view('news.show', [
            'news' => $news,
            'others' => News::published()->where('id', '!=', $news->id)->take(3)->get(),
        ]);
    }
}
