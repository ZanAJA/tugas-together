<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::orderBy('id', 'asc')->get();
        return view('welcome', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'task' => 'required|string|max:255|unique:tasks,task'
        ], [
            'task.unique' => 'Tugas ini sudah ada dalam daftar.'
        ]);

        Task::create(['task' => $request->task]);

        return redirect()->route('home')->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'task' => 'required|string|max:255'
        ]);

        $task = Task::findOrFail($id);
        $task->task = $request->task;
        $task->save();

        return redirect()->route('home')->with('success', 'Tugas berhasil diperbarui!');
    }

    public function confirmDelete($id)
    {
        $task = Task::findOrFail($id);
        return view('tasks.delete', compact('task'));
    }

    public function destroy($id)
    {
        Task::destroy($id);
        return redirect()->route('home')->with('success', 'Tugas berhasil dihapus!');
    }
}
