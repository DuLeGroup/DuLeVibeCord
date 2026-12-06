<?php

namespace App\Http\Controllers;

use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Session;

class AuthController extends Controller
{
    public function regestration(Request $request)
    {

        $validator = Validator::make($request->all(), rules: [
            'username' => 'required|string|min:3|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'privacy_policy' => 'required|accepted'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        // dd($data);
        $user = User::create([
            'username' => $data["username"],
            'name' => $data["username"],
            'about' => null,
            'email' => $data["email"],
            'password' => Hash::make($data["password"])
        ]);

        Session::put("logined", true);
        Session::put("username", $data["username"]);
        Session::put("name", $data["username"]);
        Session::put("user", $user);

        return redirect('/');
    }
}
