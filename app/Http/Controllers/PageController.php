<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Tag;
use App\Models\Testimonial;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $services = Service::orderBy('sort_order')->get();
        $doctors = Doctor::orderBy('sort_order')->take(8)->get();
        $testimonials = Testimonial::orderBy('sort_order')->get();
        return view('home', compact('services', 'doctors', 'testimonials'));
    }

    public function about(): View
    {
        return view('about');
    }

    public function services(): View
    {
        $services = Service::orderBy('sort_order')->get();
        return view('services', compact('services'));
    }

    public function doctors(): View
    {
        $doctors = Doctor::orderBy('sort_order')->get();
        return view('doctors', compact('doctors'));
    }

    public function blog(): View
    {
        $category = trim((string) request()->get('category', ''));
        $sort = request()->get('sort', 'recent'); // recent | most_read

        $baseQuery = BlogPost::published();
        if ($category !== '') {
            $baseQuery->where('category_ar', $category);
        }

        $orderColumn = $sort === 'most_read' ? 'read_count' : 'published_at';
        $orderedIds = (clone $baseQuery)->orderByDesc($orderColumn)->pluck('id');
        $total = $orderedIds->count();

        $featured = null;
        if ($total >= 2) {
            $featured = BlogPost::published()->find($orderedIds->first());
        }

        $postsQuery = clone $baseQuery;
        if ($featured) {
            $postsQuery->where('id', '!=', $featured->id);
        }
        $posts = $postsQuery->orderByDesc($orderColumn)->paginate(9)->withQueryString();

        $categories = BlogPost::published()->whereNotNull('category_ar')->where('category_ar', '!=', '')->distinct()->pluck('category_ar')->values();
        $tags = Tag::orderBy('sort_order')->get();
        $mostReadPosts = BlogPost::published()->orderByDesc('read_count')->take(5)->get();

        return view('blog', compact('posts', 'featured', 'tags', 'mostReadPosts', 'categories', 'category', 'sort'));
    }

    public function blogShow(BlogPost $post): View|\Illuminate\Http\Response
    {
        if (! $post->published_at || $post->published_at->isFuture()) {
            abort(404);
        }
        return view('blog-show', compact('post'));
    }

    public function contact(): View
    {
        return view('contact');
    }

    public function booking(): View
    {
        $doctors = Doctor::orderBy('sort_order')->get();
        $services = Service::orderBy('sort_order')->get();
        return view('booking', compact('doctors', 'services'));
    }
}
