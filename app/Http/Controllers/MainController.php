<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MainController extends Controller
{

    private $e = 2.718;
    private $u235 = 8.2e13;
    private $c = 300000;
    private $mtnt = 4.184e15;

    public function list()
    {
        return view("main", []);
    }

    public function fuel(Request $request)
    {
        $sped1 = $request->input('sped1', 0);
        $sped2 = $request->input('sped2', 0);
        $save =  $request->input('save');
        if ($save) {

            $validator = Validator::make($request->all(), [
                'sped1' => 'required|int',
                'sped2' => 'required|int',
            ]);

            if ($validator->fails()) {
                $validated = $validator->errors()->all();
                return view("fuel", ["sped1" =>  $sped1, "sped2" =>  $sped2, 'errorforms' => implode(", ", $validated),  "calco" => []]);
            } else {
                $validated = $validator->validated();
                $potega = $validated['sped2'] / $validated['sped1'];
                $ecalc = pow($this->e, $potega);
                $ecalc = $ecalc - 1;
                $calco['mk'] = 1 / $ecalc;

                return view("fuel", ["sped1" => $validated['sped1'], "sped2" => $validated['sped2'],  "calco" => $calco]);
            }
        }
        return view("fuel", ["sped1" =>  $sped1, "sped2" =>  $sped2, "calco" => []]);
    }

    public function calcforce(Request $request)
    {
        $sped1 = $request->input('sped1', 0);
        $masa = $request->input('masa', 0);

        $save =  $request->input('save');
        if ($save) {

            $validator = Validator::make($request->all(), [
                'sped1' => 'required|int',
                'masa' => 'required|int',
            ]);

            if ($validator->fails()) {
                $validated = $validator->errors()->all();
                return view("force", ["sped1" =>  $sped1, "masa" =>  $masa,  'errorforms' => implode(", ", $validated),  "calco" => []]);
            } else {
                $validated = $validator->validated();
                $s =  $validated['sped1'] * 1000;
                $m = $validated['masa'] * 1000;
                $calco['res'] =  ($s * $s * $m) / 2;
                $calco['res2'] = $this->scale($calco['res']);
                $calco["res3"] = $calco['res'] / $this->u235;
                $calco["res4"] = $this->scale2($calco['res3']);

                return view("force", ["sped1" => $validated['sped1'], "masa" => $validated['masa'], "calco" => $calco]);
            }
        }
        return view("force", ["sped1" =>  $sped1, "masa" =>  $masa, "calco" => []]);
    }

    private function scale($res)
    {

        $deby = ["", "k", "M", "G", "T", "P", "E", "Z", "Y", "R", "Q"];
        $r = 0;
        while ($res > 1000) {
            $r++;
            $res /= 1000;
        }
        return $res . " " . $deby[$r] . "J";
    }

    private function scale2($res)
    {
        if ($res < 0.001) {
            return ($res * 1000) . " g";
        }
        if ($res > 1000) {
            return ($res / 1000) . " t";
        }
        return $res . " kg";
    }

    public function relativity(Request $request)
    {
        $sped1 = $request->input('sped1', 0);

        $save =  $request->input('save');
        if ($save) {

            $validator = Validator::make($request->all(), [
                'sped1' => 'required|int',
            ]);

            if ($validator->fails()) {
                $validated = $validator->errors()->all();
                return view("relval", ["sped1" =>  $sped1,  'errorforms' => implode(", ", $validated),  "calco" => []]);
            } else {
                $validated = $validator->validated();
                $s = $validated['sped1'];
                $calco["res"] = 1 / (sqrt(1 - (pow($s, 2) / pow($this->c, 2))));

                return view("relval", ["sped1" => $validated['sped1'],  "calco" => $calco]);
            }
        }
        return view("relval", ["sped1" =>  $sped1,   "calco" => []]);
    }

    public function metforce(Request $request)
    {

        $sped1 = $request->input('sped1', 0);
        $promien = $request->input('promien', 0);
        $calco = [];

        $save =  $request->input('save');
        if ($save) {

            $validator = Validator::make($request->all(), [
                'sped1' => 'required|int',
                'promien' => 'required|int',
            ]);

            if ($validator->fails()) {
                $validated = $validator->errors()->all();
                return view("metforce", ["sped1" =>  $sped1, "promien" =>  $promien,  'errorforms' => implode(", ", $validated),  "calco" => []]);
            } else {
                $validated = $validator->validated();

                $volume = $validated['promien'] * $validated['promien'] * $validated['promien'] * M_PI;
                $volume = (4 * $volume) / 3;
                $masa = (7.8 * $volume) / 1000; // metoryt żelazny
                $calco['m'] = $this->scale2($masa);
                $calco['e'] = ($validated['sped1'] * $validated['sped1'] * $masa) / 2;
                $calco['e2'] =  $this->scale($calco['e']);
                $calco["res"] = $calco['e'] / $this->u235;
                $calco["res2"] = $this->scale2($calco['res']);
                $calco["res3"] = $calco['e'] / $this->mtnt;

                return view("metforce", ["sped1" => $validated['sped1'], "promien" => $validated['promien'], "calco" => $calco]);
            }
        }
        return view("metforce", ["sped1" =>  $sped1, "promien" =>  $promien, "calco" => []]);
    }

    public function info($id)
    {

        return view("info", ["id" => $id]);
    }
}
