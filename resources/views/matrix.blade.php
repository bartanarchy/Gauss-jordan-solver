@extends('layouts.app')

@section('content')

<form method="POST" action="/solve">
    @csrf

    <div class="flex justify-center">
        <div class="bg-slate-50 p-6 rounded-xl shadow-inner">

            @for($i = 0; $i < $size; $i++)
                <div class="flex gap-2 mb-2">
                @for($j = 0; $j < $size + 1; $j++)
                    <input type="number"
                    name="matrix[{{ $i }}][{{ $j }}]"
                    class="w-16 h-12 text-center border border-slate-300 
                               rounded-md focus:ring-2 focus:ring-blue-500
                               {{ $j == $size ? 'border-l-4 border-blue-600 bg-blue-50' : 'bg-white' }}">
                    @endfor
        </div>
        @endfor

    </div>
    </div>

    <button type="submit"
        class="mt-6 w-full bg-green-600 text-white py-2 rounded-lg 
               font-semibold hover:bg-green-700 transition">
        Solve Gauss-Jordan
    </button>

</form>

@endsection