<?php

namespace App\Http\Controllers;
use App\Models\Category ;
use App\Models\Meal ;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    function index (){
        $categories = Category::count();
        $meals = Meal::count();
        return(view('dashboard',compact('categories','meals')));
    }
}
