<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GaussController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function generate(request $request)
    {
        $size = $request->size;
        return view('matrix', compact('size'));
    }

    public function solve(Request $request)
{
    $matrix = $request->matrix;

    $rows = count($matrix);
    $cols = count($matrix[0]);

    for ($i = 0; $i < $rows; $i++) {
        for ($j = 0; $j < $cols; $j++) {
            $matrix[$i][$j] = (float)$matrix[$i][$j];
        }
    }

    $steps = [];

    $steps[] = [
        'matrix' => $matrix,
        'description' => 'Matriks Awal'
    ];

    for ($i = 0; $i < $rows; $i++) {

        $pivot = $matrix[$i][$i];

        if ($pivot == 0) {
            return "Pivot bernilai 0, sistem tidak bisa diproses.";
        }

        if ($pivot != 1) {
            for ($j = 0; $j < $cols; $j++) {
                $matrix[$i][$j] /= $pivot;
            }

            $steps[] = [
                'matrix' => $matrix,
                'description' => "R" . ($i+1) . " = R" . ($i+1) . " / " . $pivot
            ];
        }

        for ($k = 0; $k < $rows; $k++) {
            if ($k != $i) {

                $factor = $matrix[$k][$i];

                if ($factor != 0) {

                    for ($j = 0; $j < $cols; $j++) {
                        $matrix[$k][$j] -= $factor * $matrix[$i][$j];
                    }

                    $steps[] = [
                        'matrix' => $matrix,
                        'description' =>
                            "R" . ($k+1) . " = R" . ($k+1) .
                            " - (" . $factor . ")R" . ($i+1)
                    ];
                }
            }
        }
    }

    return view('result', compact('steps'));
}
}
