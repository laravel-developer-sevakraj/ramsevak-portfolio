<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectDetailsController extends Controller
{
    public function hospital(){
        return view('project-details.hospital');
    }

     public function restaurant(){
        return view('project-details.restaurant');
    }

     public function agriculture(){
        return view('project-details.agriculture');
    }

    
     public function cambridge(){
        return view('project-details.cambridge');
    }
}
