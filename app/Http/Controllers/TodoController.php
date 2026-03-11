<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TodoController extends Controller
{
    public function index(Request $request): View
    {
        $query = Todo::orderBy('created_at', 'desc');

        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->has('filter_category') && $request->filter_category != 'all') {
            $query->where('category', $request->filter_category);
        }

        $todos = $query->get();

        $stats = [
            'total' => Todo::count(),
            'completed' => Todo::where('is_completed', true)->count(),
            'pending' => Todo::where('is_completed', false)->count(),
            'urgent' => Todo::where('category', 'urgent')->count(),
        ];

        return view('welcome', compact('todos', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:personal,work,urgent',
        ]);

        Todo::create([
            'title' => $request->title,
            'category' => $request->category,
            'is_completed' => false,
            'is_bookmarked' => false,
        ]);

        return redirect()->back()->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function update(Request $request, Todo $todo): RedirectResponse
    {
        $request->validate([
            'action' => 'required|in:toggle_complete,cycle_category,update_title,toggle_bookmark',
            'title' => 'nullable|string|max:255',
        ]);

        if ($request->action == 'toggle_complete') {
            $todo->update(['is_completed' => !$todo->is_completed]);
        } elseif ($request->action == 'cycle_category') {
            $categories = ['personal', 'work', 'urgent'];
            $currentKey = array_search($todo->category, $categories);
            $nextKey = ($currentKey + 1) % count($categories);
            $todo->update(['category' => $categories[$nextKey]]);
        } elseif ($request->action == 'update_title') {
            $todo->update(['title' => $request->title]);
        } elseif ($request->action == 'toggle_bookmark') {
            $todo->update(['is_bookmarked' => !$todo->is_bookmarked]);
        }

        return redirect()->back()->with('success', 'Tugas berhasil diupdate!');
    }

    public function destroy(Todo $todo): RedirectResponse
    {
        $todo->delete();
        return redirect()->back()->with('success', 'Tugas berhasil dihapus!');
    }
}