<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $name = $request->input('name');

        try {

            if ($user = User::findByName($name)) {
                User::loginUser($user);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Login success'
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Login failed'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Login failed ' . $e->getMessage()
            ]);
        }

    }
}
