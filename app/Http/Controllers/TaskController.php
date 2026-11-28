<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index(){
        // $tasks = DB::table('tasks')->get();
        $tasks = Task::all();
        return view('tasks' , compact('tasks'));
    }

    public function create(Request $request){
        // DB::table('tasks')-> insert(['name' => $task_name]);
        $task = new Task;
        $task->name = $request->name;
        $task->save();
        return redirect()->back();
    }

    public function destroy($id){
        // DB::table("tasks")->where('id',$id)->delete();
        Task::findOrFail($id)->delete();
        return redirect()->back();
    }

    public function edit($id){
        // $task = DB::table('tasks') -> where('id',$id)->first();
        // $tasks = DB::table('tasks')->get();
        $task = Task::findOrFail($id);
        $tasks = Task::all();
        return view('tasks',compact('task','tasks'));
    }

    public function update(Request $request){
        // $id = $request->id;
        // $task = DB::table('tasks') -> where('id','=', $id) -> update(['name' => $request->name]);
        $task = Task::findOrFail($request->id);
        $task->name = $request->name;
        $task->save();
        return redirect('/tasks');
    }
}
