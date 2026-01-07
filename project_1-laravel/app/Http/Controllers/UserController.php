<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //Register function
    public function Register(Request $request)
    {
        $userInfo = $request->validate([
            /* Uses the "name=''" to make all the inputs have requirements */
            'username' => ['required', 'min:5', 'max:25'],
            'email' => ['required','email'],
            'password' => ['required', 'min:8']
        ]);

        return 'Testing register';
    }
}
