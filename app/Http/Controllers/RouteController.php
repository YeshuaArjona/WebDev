<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Blog;
use Illuminate\Support\Facades\DB;

class RouteController extends Controller {
    public function users(){
        $users = User::with('blogs')->withCount('blogs')->get();
        return view('user.users', compact('users'));
    }
    
    public function store(Request $request){
        $name = $request->input('name');
        $email = $request->input('email');

        DB::table('users')->insert([
            "name" => $name,
            "email" => $email
        ]);
    return redirect()->route('user.users')->with('success', 'User saved');
    }

    public function userlist(){
        $users = User::with('blogs')->withCount('blogs')->get();
        return view('user.userlist', compact('users'));
    }

    public function blog(){
        $blogs = Blog::with('user')->latest()->get();
        return view('user.blog', compact('blogs'));
    }

        public function newblog(){
        $users = User::orderBy('name')->get();
        return view('user.newblog', compact('users'));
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