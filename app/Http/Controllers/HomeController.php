<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of published blogs on the homepage.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get all published blogs with author information
        // Ordered by latest first, paginated 12 per page
        $blogs = Blog::with('user')
            ->where('status', 'published')
            ->latest()
            ->paginate(12);
            
        return view('home', compact('blogs'));
    }

    /**
     * Display the specified blog post.
     * Only published blogs are accessible to the public.
     *
     * @param  \App\Models\Blog  $blog
     * @return \Illuminate\View\View
     */
    public function show(Blog $blog)
    {
        // Security: Only show published blogs to public
        // Draft and archived blogs return 404
        if ($blog->status !== 'published') {
            abort(404, 'Blog post not found.');
        }
        
        // Load the author relationship
        $blog->load('user');
        
        return view('detail', compact('blog'));
    }
}