<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
     public function dashboard() {
    return view('gaming.read');
     }

     public function mikrotik() {
          return view('partials.tempatproject');
     }
     public function routing() {
          return view('partials.tempatproject2');
     }

}
