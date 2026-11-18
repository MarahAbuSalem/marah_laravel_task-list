<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(){
        $users = DB::table('users')->get();
        return view('users', compact('users'));
    }

    public function create(){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        DB::table('users')->insert([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);
        return redirect()->back();
    }

    public function destroy($id){
        DB::table('users')->where('id', $id)->delete();
        return redirect()->back();
    }

    public function edit($id){
        $user = DB::table('users')->where('id', $id)->first();
        $users = DB::table('users')->get();
        return view('users', compact('user', 'users'));
    }

    public function update(){
        $id = $_POST['id'];
        DB::table('users')->where('id', '=', $id)->update([
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'password' => $_POST['password'],
        ]);
        return redirect('/users');
    }
}
