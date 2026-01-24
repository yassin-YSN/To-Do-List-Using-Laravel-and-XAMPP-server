<?php

namespace App\Http\Controllers;
use App\Models\ToDo;
use Illuminate\Http\Request;

class ToDoController extends Controller
{

    public function index(){
        $tasks = ToDo::all();
        return view('todo', compact('tasks'));
    }


  // storing tasks
    public function store(Request $request){
        // applaying valodation to data or a request recived
        $validated = $request->validate([
            'titel' => 'required | max:255',
            'description' => 'nullable'
        ]);
         ToDo::create($validated);
        return redirect()->route('task.index');
    }

    /*
        Editing Block
                           */
    public function edit($id){
        $task = ToDo::findOrFail($id);
        return view('edit', compact('task'));
    }

    public function update(Request $request, $id){
        $task = ToDo::findOrFail($id);
        $task->titel = $request->titel;
        $task->description = $request->description;
        $task->update();
        return redirect()->route('task.index');
    }

    public function delete($id){
        $task = ToDo::findOrFail($id);
        $task->delete();
        return redirect()->route('task.index');
    }
}
