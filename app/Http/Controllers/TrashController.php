<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TrashController extends Controller
{
    private function trashables(): array
    {
        return [
            'users' => [
                'label' => 'Users',
                'model' => User::class,
                'title' => fn (User $user) => $user->name,
                'meta' => fn (User $user) => 'deleted ' . $user->deleted_at->diffForHumans(),
                'delete_title' => 'Delete user forever?',
                'delete_message' => fn (User $user) =>
                    "{$user->name} will be permanently removed along with their blogs and comments. This cannot be undone.",
                'force_delete' => function (User $user) {
                    // Remove the user's blogs (active + trashed) before removing the user
                    $user->blogs()->withTrashed()->forceDelete();
                    $user->forceDelete();
                },
            ],
            'blogs' => [
                'label' => 'Blogs',
                'model' => Blog::class,
                'with' => ['user'],
                'title' => fn (Blog $blog) => $blog->title,
                'meta' => fn (Blog $blog) =>
                    'by ' . ($blog->user?->name ?? 'Unknown') . ' · deleted ' . $blog->deleted_at->diffForHumans(),
                'delete_title' => 'Delete blog forever?',
                'delete_message' => fn (Blog $blog) =>
                    "'{$blog->title}' will be permanently removed. This cannot be undone.",
                'force_delete' => fn (Blog $blog) => $blog->forceDelete(),
            ],
        ];
    }

    public function index(): View
    {
        $sections = collect($this->trashables())->map(function (array $config, string $type) {
            $query = $config['model']::onlyTrashed()->latest('deleted_at');

            if (!empty($config['with'])) {
                $query->with($config['with']);
            }

            return [
                'type' => $type,
                'label' => $config['label'],
                'items' => $query->get()->map(fn ($item) => [
                    'id' => $item->id,
                    'title' => ($config['title'])($item),
                    'meta' => ($config['meta'])($item),
                    'delete_title' => $config['delete_title'],
                    'delete_message' => ($config['delete_message'])($item),
                ]),
            ];
        });

        return view('trash.index', compact('sections'));
    }

    public function restore(string $type, int $id): RedirectResponse
    {
        $config = $this->resolveType($type);
        $item = $config['model']::onlyTrashed()->findOrFail($id);
        $item->restore();

        return redirect()->route('trash.index')->with('success', 'Item restored successfully.');
    }

    public function forceDelete(string $type, int $id): RedirectResponse
    {
        $config = $this->resolveType($type);
        $item = $config['model']::onlyTrashed()->findOrFail($id);
        ($config['force_delete'])($item);

        return redirect()->route('trash.index')->with('success', 'Item permanently deleted.');
    }

    private function resolveType(string $type): array
    {
        $map = $this->trashables();
        abort_unless(isset($map[$type]), 404);

        return $map[$type];
    }
}
