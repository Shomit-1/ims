<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(){
        $captchData=$this->getCaptchaData();
        return view('auth.login',compact('captchData'));
    }
    private function getCaptchaData(){
        $end_point = 'captcha/api/flat';
        $response_url = url('/'.$end_point);
        return json_decode(file_get_contents($response_url));
    }
    public function login(Request $request){
        $request->validate([
            'username' => 'required|string|min:3',
            'password' => 'required|string|min:6',
            'captcha' => 'required|captcha_api:' . $request->input('hidden_key') . ',flat'
        ],
        [
            'captcha.captcha_api' => 'Captcha is not valid.'
        ]
        );
        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            $user = Auth::user();
            session([
                'user_id' => $user->id,
                'username' => $user->username,
                'name' => $user->name, // assuming you have a name column
            ]);
            return redirect()->route('dashboard')->with('success', 'Login successful');
        } else {
            //dd('Login not successful');
            return redirect()->back()->withErrors(['login_error' => 'Invalid credentials'])->withInput();
        }
    }
}
