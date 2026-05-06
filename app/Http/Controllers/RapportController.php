<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\View\View;

class RapportController extends Controller
{
    public function index(): View
    {
        


        return view('syndic.rapports.index');
    }
}