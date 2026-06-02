<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index()
    {
        $featuredPosts = BlogPost::published()->where('is_featured', true)->latest('published_at')->take(3)->get();
        $featuredIds = $featuredPosts->pluck('id');

        $posts = BlogPost::published()
                           ->whereNotIn('id', $featuredIds)
                           ->latest('published_at')
                           ->paginate(9);
        
        $heroSetting = \App\Models\Setting::where('key', 'store_blog_hero')->first();
        $hero = $heroSetting ? $heroSetting->value : [
            'title' => 'مدونة <span class="highlight">جي آر موتورز</span>',
            'subtitle' => 'تابع أحدث أخبار السيارات، النصائح، والمقالات الحصرية.',
            'image' => null
        ];

        return view('store.blog.index', compact('featuredPosts', 'posts', 'hero'));
    }

    public function show($slug)
    {
        $post    = BlogPost::published()->where('slug', $slug)->firstOrFail();
        $related = BlogPost::published()
                           ->where('id', '!=', $post->id)
                           ->latest('published_at')
                           ->limit(3)
                           ->get();
        return view('store.blog.show', compact('post', 'related'));
    }
}
