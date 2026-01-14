<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index() 
    {
        return Todo::all();
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required']);
        return Todo::create(['name' => $request->name]);
    }

    public function update(Request $request, Todo $todo)
    {
        $todo->update(['done' => $request->done]);
        return $todo;
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();
        return response()->noContent();
    }
}
