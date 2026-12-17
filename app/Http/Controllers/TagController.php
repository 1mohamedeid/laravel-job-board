<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Redirect;

class TagController extends Controller
{
    function index(){
        $data = Tag::all();
        return view('tag.index', ['tags' => $data, 'pageTitle' => 'tags']);
    }

    function create(){
       Tag::create([
            'title' => 'CSS'
        ]);
        return redirect('/tags');
    }
    function testManyToMany(){
        // $post1 = Post::findOrFail(1);
        // $post7 = Post::findOrFail(7);
        // $post1->tags()->attach([1,2]);
        // $post7->tags()->attach([1]);
        // return response()->json(([
        //     'post1' => $post1->tags,
        //     'post2' => $post7->tags
        // ]));
        $tag = Tag::findOrFail(1);
        $tag->posts()->attach([1]);
        return response()->json(([
            'tag' => $tag->title,
            'posts' => $tag->posts
        ]));
    }
}
