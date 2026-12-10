<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Tanulok;
use App\Models\Szallitas;
use App\Models\Autok;
use App\Models\Szinesz;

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


    public function Autok() {
        $data = Autok::all();
        return view('autok', [
            'data' => $data
        ]);
    }

    public function AutokBTN(Request $req) {
        $req -> validate([
            'rendszam'      => 'required|min:6|max:9',
            'marka'         => 'required|min:2',
            'tipus'         => 'required|min:2',
            'szin'          => 'required|min:2'
        ], [
            'required'      => "Kötelező megadni!",
            'rendszam.min'  => "Minimum 3 karakter legyen!",
            'rendszam.max'  => "Maximum 9 karakter legyen!",
            'marka.min'     => "Minimum 2 karakter legyen!",
            'tipus.min'     => "Minimum 2 karakter legyen!",
            'szin.min'      => "Minimum 2 karakter legyen!"
        ]);

        $data               = new Autok;
        $data['rendszam']   = $req['rendszam'];
        $data['marka']      = $req['marka'];
        $data['tipus']      = $req['tipus'];
        $data['evjarat']    = $req['evjarat'];
        $data['szin']       = $req['szin'];

        $data -> save();
        return redirect('/autok') -> with([
            'succes' => "Sikeres adatfeltöltés!"
        ]);
    }

    public function Szineszek() {
        $data = Szinesz::all();
        return view('szineszek', [
            'data' => $data
        ]);
    }

    public function SzineszekBTN(Request $req) {
        $req -> validate([
            'nev'           => 'required|min:2',
            'szuletes'      => 'required',
            'nemzet'        => 'required|min:2'
        ], [
            'required'      => "Kötelező megadni!",
            'min'           => "Minimum 2 karakter hosszó szöveg legyen!",
        ]);

        $data               = new Szinesz;
        $data['nev']        = $req['nev'];
        $data['szuletes']   = $req['szuletes'];
        $data['nemzet']     = $req['nemzet'];
        if ($req -> has('oscar_dij')) {
            $data['oscar_dij']  = 'i';
        } else {
            $data['oscar_dij']  = 'n';
        }

        $data -> save();
        return redirect('/szineszek') -> with([
            'succes' => "Sikeres adatfeltöltés!"
        ]);
    }
}
