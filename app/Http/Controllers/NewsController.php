<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewPost;


class NewsController extends Controller
{
    
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');

        $query = NewPost::published()
            ->with('user')
            ->orderBy('published_at', 'desc');

        if ($type !== 'all') {
            $query->where('type', $type);
        }

        $posts = $query->paginate(12);

        return view('news.index', compact('posts', 'type'));
    }
    
}
