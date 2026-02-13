@extends('layouts.app')

@section('title', 'Accès Refusé')
@section('page-title', 'Erreur 403')

@section('content')
<div class="hero min-h-[70vh] bg-base-200 rounded-lg">
    <div class="hero-content text-center">
        <div class="max-w-md">
            <div class="mb-6 flex justify-center">
                <div class="rounded-full bg-red-100 p-6">
                    <svg class="h-16 w-16 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
            </div>
            <h1 class="text-5xl font-bold text-base-content">Accès Refusé</h1>
            <p class="py-6 text-base-content/70">
                Désolé, vous n'avez pas les permissions nécessaires pour accéder à cette page. 
                Si vous pensez qu'il s'agit d'une erreur, veuillez contacter l'administrateur.
            </p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Tableau de bord
                </a>
                <button onclick="history.back()" class="btn btn-outline">
                    Retour
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
