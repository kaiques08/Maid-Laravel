@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
            <h1 class="text-3xl font-bold mb-6">Bem-vindo à nossa Loja!</h1>
            <p class="mb-8 text-lg">Descubra nossas coleções exclusivas.</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @for ($i = 1; $i <= 6; $i++)
                <div class="bg-gray-50 rounded-lg p-4">
                    <img src="https://coreva-normal.trae.ai/api/ide/v1/text_to_image?prompt=fashion%20outfit%20product%20image&image_size=square_hd" alt="Produto {{ $i }}" class="w-full h-64 object-cover rounded-lg mb-4">
                    <h3 class="text-xl font-semibold">Produto {{ $i }}</h3>
                    <p class="text-gray-600 mt-2">R$ {{ number_format(rand(100, 500), 2, ',', '.') }}</p>
                </div>
                @endfor
            </div>
        </div>
    </div>
</div>
@endsection
