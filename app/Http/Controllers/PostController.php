<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Redirect;

class PostController extends Controller
{
    function index(){
        $data = Post::all();
        return view('post.index', ['posts' => $data, 'pageTitle' => 'Blog']);
    }
    function show($id){
        $post = Post::findOrFail($id);
        return view('post.show', ['post' => $post, 'pageTitle' => $post->title]);
    }

    function create(){
       $post =  Post::create([
            'title' => 'My Find Unique Post',
            'body' => 'This Is Test Find',
            'author' => 'Mohamed',
            'published' => true
        ]);
        return redirect('/blog');
    }
}
