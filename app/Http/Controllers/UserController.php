<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    function addUser(Request $request){
        echo $request->skill;
        echo "<br/>";
        echo $request->gender;
        echo "<br/>";
        echo $request->hobby;
        echo "<br/>";
        echo $request->age;
        //return $request;
    }
}
