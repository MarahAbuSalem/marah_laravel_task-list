<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(){
        // $users = DB::table('users')->get();
        $users = User::all();
        return view('users', compact('users'));
    }

    public function create(Request $request){
        // $name = $request->name;
        // $email = $request->email;
        // $password = $request->password;
        // DB::table('users')->insert([
        //     'name' => $name,
        //     'email' => $email,
        //     'password' => $password,
        // ]);
        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password;
        $user->save();
        return redirect()->back();
    }

    public function destroy($id){
        // DB::table('users')->where('id', $id)->delete();
        User::findOrFail($id)->delete();
        return redirect()->back();
    }

    public function edit($id){
        // $user = DB::table('users')->where('id', $id)->first();
        // $users = DB::table('users')->get();
        $user = User::findOrFail($id);
        $users = User::all();
        return view('users', compact('user', 'users'));
    }

    public function update(Request $request){
        // $id = $request->id;
        // DB::table('users')->where('id', '=', $id)->update([
        //     'name' => $request->name,
        //     'email' => $request->email,
        //     'password' => $request->password,
        // ]);
        $user = User::findOrFail($request->id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password;

        $user->save();
        return redirect('/users');
    }
}
