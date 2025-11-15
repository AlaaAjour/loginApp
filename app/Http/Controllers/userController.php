<?php

namespace App\Http\Controllers;
use App\Models\usersinfo;
use Illuminate\Http\Request;

class userController extends Controller
{
    public function store(Request $request) {
        usersinfo::create(
            ['fname' => $request->fname,
                        'lname' => $request->lname,
                        'email' => $request->email,
                        'password' => bcrypt($request->password)]);
     return redirect('login')->with('success','true');

    }


}
