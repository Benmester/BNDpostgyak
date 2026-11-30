<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tanulok;

class AppController extends Controller
{
    public function Tanulok() {
        $data = Tanulok::all();
        return view('welcome', [
            'data' => $data
        ]);
    }

    public function TanulokBTN() {

    }

}
