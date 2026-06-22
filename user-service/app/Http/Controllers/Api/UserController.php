<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function index()
    {
        return response()->json(User::all());
    }

    public function show($id)
    {
        return response()->json(User::findOrFail($id));
    }

    public function store(Request $request)
    {

        $request->validate([

            'name'=>'required',

            'email'=>'required|email|unique:users',

            'password'=>'required|min:6'

        ]);

        $user=User::create([

            'name'=>$request->name,

            'email'=>$request->email,

            'password'=>Hash::make($request->password)

        ]);

        return response()->json([

            'message'=>'User Created',

            'data'=>$user

        ],201);

    }

    public function update(Request $request,$id)
    {

        $user=User::findOrFail($id);

        $user->update([

            'name'=>$request->name,

            'email'=>$request->email

        ]);

        return response()->json([

            'message'=>'User Updated',

            'data'=>$user

        ]);

    }

    public function destroy($id)
    {

        User::findOrFail($id)->delete();

        return response()->json([

            'message'=>'User Deleted'

        ]);

    }

}