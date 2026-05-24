{{-- resources/views/clients/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Modifier Client')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex items-center mb-6">
        <a href="{{ route('clients.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-user-edit text-yellow-600 mr-2"></i>
            Modifier Client : {{ $client->nom }}
        </h1>
    </div>

    <form action="{{ route('clients.update', $client->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        @include('clients.partials.form', ['client' => $client])
        
        <div class="flex justify-end space-x-3 mt-6 pt-6 border-t">
            <a href="{{ route('clients.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition">
                <i class="fas fa-times mr-2"></i> Annuler
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                <i class="fas fa-save mr-2"></i> Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection