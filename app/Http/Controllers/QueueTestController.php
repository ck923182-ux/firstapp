<?php

namespace App\Http\Controllers;

use App\Jobs\SendWelcomeEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;


use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Events\UserRegistered;


class QueueTestController extends Controller
{
    public function test()
    {
        $user = User::create([
            'name' => "9feb",
            'email'=> "9feb@gmail.com",
            'password' => Hash::make('har')
        ]);
        // SendWelcomeEmail::dispatch($user->email, $user->name);
            event(new UserRegistered($user));
                return 'User created & event fired';


        // return "Job Dispatched With Minutes dealy data";
    }
}
