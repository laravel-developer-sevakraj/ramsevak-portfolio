<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
   public function Homelayout(){

    return view('Homelayout');
   }

     public function index(){
    
    return view('index');
   }
    public function about(){
    
    return view('about');
   }

    public function contact(){
    
    return view('contact');
   }

   
    public function skill(){
    
    return view('skill');
   }

      
    public function services(){
    
    return view('services');
   }

    public function project(){
    
    return view('project');
   }

}
