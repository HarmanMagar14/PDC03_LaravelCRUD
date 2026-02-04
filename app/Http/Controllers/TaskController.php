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
        return response()->json(Task::all());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function store(Request $request)
    {
        $task = new Task();
        $task->title = 'New Task';
        $task->description = 'Task description';
        $task->save();
    }


    public function show(Task $task)
    {
        return response()->json($task->toArray(), 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $allInput = $request->all();
        $task->title = $allInput['title'];
        $task->description = $allInput['description'];
        $task->save();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();
    }
}
