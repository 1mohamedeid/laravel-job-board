<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentContreoller extends Controller
{
        function index(){
        $data = Comment::all();
        return view('comment.index', ['comments' => $data, 'pageTitle' => 'comment']);
    }
        function show($id){
        $comment = Comment::findOrFail($id);
        return view('comment.show', ['comment' => $comment, 'pageTitle' => $comment->title]);
    }

    function create(){
    //    Comment::create([
    //         'author' => 'Mohamed',
    //         'content' => 'My First Comment',
    //         'post_id' => 6
    //     ]);
    Comment::factory(5)->create();
        return redirect('/comment');
    }
}
