<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostResource;
use App\Models\Post;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class BlogController extends Controller
{
    public function show($slug)
    {
        $post = Post::where('slug->' . LaravelLocalization::getCurrentLocale(), $slug)->firstOrFail();
        $postData = PostResource::make($post)->toArray(request());

        return view('frontend.blog.show', array_merge($this->sharedViewData(), [
            'post' => $postData,
        ]));
    }
}
