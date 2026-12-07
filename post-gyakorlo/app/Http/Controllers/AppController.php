<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Tanulok;
use App\Models\Szallitas;

class AppController extends Controller
{
    public function Tanulok() {
        $data = Tanulok::all();
        $agazat = ["Elektronika és elektrotechnika", "Informatika és távközlés", "Rendészet és közszolgálat"];
        return view('welcome', [
            'data' => $data,
            'agazat' => $agazat
        ]);
    }

    public function TanulokBTN(Request $req) {
        $req -> validate([
            'nev'           => 'required|min:6|max:255',
            'lakehely'      => 'required|min:2|max:255',
            'nem'           => 'required'
        ],[
            'required'      => "Kötelező megadni!",
            'nev.min'       => "Minimum 6 karakter legyen!",
            'lakhely.min'   => "Minimum 2 karakter legyen!",
            'max'           => "Maximum 255 karakter lehet!"
        ]);

        $data               = new Tanulok;
        $data['nev']        = $req['nev'];
        $data['kor']        = $req['kor'];
        $data['lakhely']    = $req['lakhely'];
        $data['nem']        = $req['nem'];
        $data['agazat']     = $req['agazat'];

        $data -> save();
        return redirect('/') -> with([
            'succes' => "Sikeres adatfeltöltés!"
        ]);
    }

}
