<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MatrixController extends Controller
{
    public function generate(Request $request)
    {
        $size = $request->size;
        return view('matrix', compact('size'));
    }

    public function calculate(Request $request)
    {
        $matrix = $request->input('matrix');
        $steps = [];

        $rowCount = count($matrix);
        $colCount = count($matrix[0]);

        for ($i = 0; $i < $rowCount; $i++) {


            $pivot = $matrix[$i][$i];

            if ($pivot != 0) {
                for ($j = 0; $j < $colCount; $j++) {
                    $matrix[$i][$j] = $matrix[$i][$j] / $pivot;
                }

                $steps[] = [
                    'matrix' => $matrix,
                    'description' => "Normalisasi baris ke-" . ($i + 1) . " agar pivot menjadi 1"
                ];
            }

          
            for ($k = 0; $k < $rowCount; $k++) {

                if ($k != $i) {

                    $factor = $matrix[$k][$i];

                    for ($j = 0; $j < $colCount; $j++) {
                        $matrix[$k][$j] = $matrix[$k][$j] - ($factor * $matrix[$i][$j]);
                    }

                    $steps[] = [
                        'matrix' => $matrix,
                        'description' => "Menghilangkan elemen kolom ke-" . ($i + 1) . " pada baris ke-" . ($k + 1)
                    ];
                }
            }
        }

        return view('result', compact('steps'));
    }
}