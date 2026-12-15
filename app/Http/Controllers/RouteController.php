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

    public function create(){
        $statuses = Status::all();
        return view('user.users', compact('statuses'));
    }

    public function store(Request $request){
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email',
            'status' => 'nullable|exists:statuses,id',
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'status_id' => $request->status,
        ]);

        return redirect('/users')->with('success', 'User saved');
    }

    public function edit($id){
        $user = User::findOrFail($id);
        $statuses = Status::all();
        return view('user.users', compact('user', 'statuses'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $id,
            'status' => 'nullable|exists:statuses,id',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'name'      => $request->name,
            'email'     => $request->email,
            'status_id' => $request->status,
        ]);

        return redirect('/users')->with('success', 'User updated');
    }

    public function userlist(Request $request){
        $users = User::with(['blogs', 'status'])
            ->withCount('blogs')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status_id', $status);
            })
            ->get();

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

    public function destroy($id){
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('user.list')->with('success', "{$user->name} moved to Trash.");
    }

    public function destroyBlog($id){
    $blog = Blog::findOrFail($id);
    $blog->delete();

    return redirect()->route('user.blog')->with('success', "'{$blog->title}' moved to Trash.");
    }

}