@extends('layouts.app')

@section('content')

<div class="space-y-8">

    @foreach($steps as $index => $step)

    <div class="bg-gradient-to-br from-white to-slate-50 
                border border-slate-200 
                shadow-lg rounded-3xl p-8 
                hover:shadow-xl transition duration-300">


        <h2 class="text-lg font-semibold text-slate-700 mb-3">
            Step {{ $index + 1 }}
        </h2>

        <div class="mb-6">
            <span class="inline-block px-4 py-2 
                        bg-blue-100 text-blue-700 
                        text-xs font-semibold 
                        rounded-full shadow-sm">
                {{ $step['description'] ?? 'Proses transformasi matriks' }}
            </span>
        </div>

        <div class="flex justify-center">
            <div class="bg-white p-5 rounded-xl shadow-inner border border-slate-200">

                @foreach($step['matrix'] as $row)
                <div class="flex gap-3 mb-3">
                    @foreach($row as $value)
                    <div class="w-20 h-14 flex items-center justify-center 
                                border border-slate-300 rounded-lg
                                text-sm
                                bg-white
                                {{ is_numeric($value) && $value == 0 ? 'text-slate-400' : 'text-slate-800 font-semibold' }}">
                        
                        {{ is_numeric($value) ? round($value, 3) : '' }}

                    </div>
                    @endforeach
                </div>
                @endforeach

            </div>
        </div>

    </div>

    @endforeach

</div>


@if(isset($solution))
<div class="mt-12 bg-green-50 border border-green-300 
            rounded-3xl p-8 shadow-lg">

    <h3 class="text-2xl font-bold text-green-700 mb-6">
        Final Solution
    </h3>

    <div class="space-y-3">
        @foreach($solution as $key => $value)
        <div class="text-lg text-green-800 font-medium">
            x{{ $key + 1 }} = {{ round($value, 4) }}
        </div>
        @endforeach
    </div>

</div>
@endif

@endsection