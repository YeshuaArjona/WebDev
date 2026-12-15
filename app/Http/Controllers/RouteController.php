<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Blog;
use App\Models\Status;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Comment;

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

    public function destroy($id){
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user.list')->with('success', "{$user->name} moved to Trash.");
    }

    public function blog(Request $request){
        $blogs = Blog::with(['user', 'category'])
            ->when($request->q, function ($query, $q) {
                $query->where('title', 'like', "%{$q}%");
            })
            ->when($request->author, function ($query, $author) {
                $query->where('user_id', $author);
            })
            ->when($request->category, function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->when($request->tag, function ($query, $tag) {
                $query->whereHas('tags', function ($q) use ($tag) {
                    $q->where('tags.id', $tag);
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('user.blog', compact('blogs', 'users', 'categories'));
    }

    public function destroyBlog($id){
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()->route('user.blog')->with('success', "'{$blog->title}' moved to Trash.");
    }

    public function newblog(){
        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        return view('user.newblog', compact('users', 'categories', 'tags'));
    }

    public function storeblog(Request $request){
        $data = $this->validateBlog($request);
        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);
        $data['body'] = $this->cleanBody($data['body'] ?? null);

        $blog = Blog::create($data);
        $blog->tags()->sync($tagIds);

        return redirect()->route('blog.show', $blog->id)->with('success', 'Blog published');
    }

    public function editblog($id){
        $blog = Blog::with('tags')->findOrFail($id);
        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        return view('user.newblog', compact('blog', 'users', 'categories', 'tags'));
    }

    public function updateblog(Request $request, $id){
        $blog = Blog::findOrFail($id);

        $data = $this->validateBlog($request);
        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);
        $data['body'] = $this->cleanBody($data['body'] ?? null);

        $blog->update($data);
        $blog->tags()->sync($tagIds);

        return redirect()->route('blog.show', $blog->id)->with('success', 'Blog updated');
    }

    public function showblog($id){
        $blog = Blog::with(['user', 'category', 'tags'])->findOrFail($id);
        $comments = $blog->comments()->with('user')->latest()->get();   // newest first (5)
        $users = User::orderBy('name')->get();                          // "Comment as" (7)

        return view('user.blogshow', compact('blog', 'comments', 'users'));
    }

    public function storecomment(Request $request, $id){
        $blog = Blog::findOrFail($id);

        $data = $request->validate([
            'user_id' => ['required', Rule::exists('users', 'id')->whereNull('deleted_at')],
            'body'    => ['required', 'string', 'max:1000'],
        ]);

        $blog->comments()->create($data);

        return redirect()->to(route('blog.show', $blog->id) . '#comments')
            ->with('success', 'Comment posted');
    }

    public function destroycomment($id){
        $comment = Comment::findOrFail($id);
        $blogId = $comment->blog_id;
        $comment->delete();

        return redirect()->to(route('blog.show', $blogId) . '#comments')
            ->with('success', 'Comment deleted');
    }

    private function validateBlog(Request $request): array
    {
        return $request->validate([
            'user_id'     => ['required', Rule::exists('users', 'id')->whereNull('deleted_at')],
            'category_id' => ['nullable', 'exists:categories,id'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'body'        => ['nullable', 'string'],
            'tags'        => ['nullable', 'array'],
            'tags.*'      => ['exists:tags,id'],
        ]);
    }

    private function cleanBody(?string $html): ?string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return null;
        }

        $html = strip_tags($html, '<p><br><div><strong><b><em><i><s><strike><a><h2><h3><blockquote><ul><ol><li>');

        $doc = new \DOMDocument();
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8">' . $html);
        libxml_clear_errors();

        foreach ($doc->getElementsByTagName('*') as $el) {
            $href = $el->nodeName === 'a' ? $el->getAttribute('href') : '';

            foreach (iterator_to_array($el->attributes) as $attr) {
                $el->removeAttributeNode($attr);
            }

            if ($el->nodeName === 'a' && preg_match('#^(https?://|mailto:)#i', $href)) {
                $el->setAttribute('href', $href);
                $el->setAttribute('target', '_blank');
                $el->setAttribute('rel', 'noopener noreferrer');
            }
        }

        $clean = '';
        $body = $doc->getElementsByTagName('body')->item(0);
        foreach ($body->childNodes as $child) {
            $clean .= $doc->saveHTML($child);
        }

        return trim(strip_tags($clean)) === '' ? null : $clean;
    }
}