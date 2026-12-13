<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Blog;

class RouteController extends controller {
    public function users(){
    $users = User::withCount('blogs')->get();
    return view('user.users', compact('users'));
    }

    public function blog(){
    $blogs = Blog::with('user')->latest()->get();
    return view('user.blog', compact('blogs'));
    }

    public function newblog(){
    $users = User::orderBy('name')->get();
    return view('user.newblog', compact('users'));
    }

    public function store(Request $request){
    $data = $request->validate([
        'name'  => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email',
    ]);

    User::create($data);
    return redirect()->route('user.users')->with('success', 'User saved');
    }

    public function storeblog(Request $request){
    $data = $request->validate([
        'user_id'     => 'required|exists:users,id',
        'title'       => 'required|string|max:255',
        'description' => 'required|string|max:255',
        'body'        => 'nullable|string',
    ]);

    Blog::create($data);

    return redirect()->route('user.blog')->with('success', 'Blog published');
    }
}