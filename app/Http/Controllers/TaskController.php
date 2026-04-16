<?php
namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{

    public function index()
    {
        $tasks = Task::with(['category', 'user'])->get();
        return view('cms.tasks.index', compact('tasks'));
    }


    public function create()
    {
        $categories = Category::all();
        $users = User::all();
        return view('cms.tasks.create', compact('categories', 'users'));
    }


public function store(Request $request)
{
    $request->validate([
        'title'       => 'required',
        'category_id' => 'required|exists:categories,id',
        'user_id'     => 'required|exists:users,id',
    ]);

    Task::create($request->all());

    return response()->json([
        'redirect' => route('tasks.index')
    ]);
}


    public function edit(Task $task)
    {
        $categories = Category::all();
        $users = User::all();
        return view('cms.tasks.edit', compact('task', 'categories', 'users'));
    }


    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->update($request->all());

        return response()->json([
        'redirect' => route('tasks.index')
        ]);
    }


    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json([
            'icon'  => 'success',
            'title' => 'Task Deleted!'
        ]);
    }


    public function trashed()
    {
        $tasks = Task::onlyTrashed()->with(['category', 'user'])->get();
        return view('cms.tasks.trashed', compact('tasks'));
    }


    public function restore($id)
    {
        Task::onlyTrashed()->findOrFail($id)->restore();
        return response()->json([
            'icon'  => 'success',
            'title' => 'Task Restored!'
        ]);
    }


    public function forceDelete($id)
    {
        Task::onlyTrashed()->findOrFail($id)->forceDelete();
        return response()->json([
            'icon'  => 'success',
            'title' => 'Task Permanently Deleted!'
        ]);
    }
}
