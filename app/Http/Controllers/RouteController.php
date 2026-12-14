<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Blog;
use App\Models\Status;
use Illuminate\Support\Facades\DB;

class RouteController extends Controller {
    public function users(){
        $users = User::with('blogs')->withCount('blogs')->get();
        $statuses = DB::table('statuses')->get();
        return view('user.users', compact('users','statuses'));
    }
    
    public function store(Request $request){
        $name = $request->input('name');
        $email = $request->input('email');
        $status = $request->input('status');

        DB::table('users')->insert([
            "name" => $name,
            "email" => $email,
            "status_id" => $status
        ]);
    return redirect()->route('user.users')->with('success', 'User saved');
    }

    public function userlist(){
        $users = User::with(['blogs', 'status'])->withCount('blogs')->get();
        $statuses = Status::all();
        return view('user.userlist', compact('users', 'statuses'));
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