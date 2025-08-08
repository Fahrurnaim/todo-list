<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Urutkan berdasarkan tenggat paling dekat
        $tasks = Task::orderBy('due_at', 'asc')->get();
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $priorities = ['low', 'medium', 'high'];
        return view('tasks.create', compact('priorities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_complete' => 'sometimes|boolean',
            'due_at'      => 'nullable|date',
            'priority'    => 'required|in:low,medium,high',
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Belum diperlukan, tapi bisa diimplementasikan sesuai kebutuhan
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $priorities = ['low', 'medium', 'high'];
        return view('tasks.edit', compact('task', 'priorities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_complete' => 'sometimes|boolean',
            'due_at'      => 'nullable|date',
            'priority'    => 'required|in:low,medium,high',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index');
    }
}
