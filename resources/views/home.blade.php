@extends('layouts.app')

@section('content')

<form method="POST" action="/generate" class="space-y-6">
    @csrf

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">
            Ukuran Matrix (n x n)
        </label>

        <input type="number" name="size" min="2" max="6"
            class="w-full border border-slate-300 rounded-lg px-4 py-2 
                   focus:ring-2 focus:ring-blue-500 focus:outline-none"
            placeholder="Masukkan ukuran matrix">
    </div>

    <button type="submit"
        class="w-full bg-blue-600 text-white py-2 rounded-lg 
               font-semibold hover:bg-blue-700 transition">
        Generate Matrix
    </button>

</form>

@endsection