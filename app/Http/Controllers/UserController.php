<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    function getUser(){
        return "Lakshay Gupta";
    }

    function getRouteName($name)
    {
        return "Hello ".($name);
    }
    function getName($name){
        return "Hello " .$name;
    }
}
