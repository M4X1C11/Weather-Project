@extends('layout') 

@section('content')
    <div class="search-container text-start" style="max-width: 600px; margin: 0 auto;">
        
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #e6edf3;">
                <i class="fa-solid fa-search me-2" style="color: #ff8c00;"></i>
                Rezultati pretrage za: "{{ $query }}"
            </h2>
            <p class="text-white mb-0">Kliknite na grad za detaljnu prognozu.</p>
        </div>
        
        <hr class="text-white opacity-25 mb-4">

        @if ($cities->isEmpty())
            <div class="text-center py-5 text-white">
                <p>Nijedan grad sa tim nazivom nije pronađen.</p>
            </div>
        @else
            <div class="list-group">
                @foreach ($cities as $city)
                    <a href="{{ route('city.forecast', ['name' => $city->name]) }}" 
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                       style="background-color: rgba(255, 255, 255, 0.05); color: #fff; border-color: rgba(255, 255, 255, 0.1); border-radius: 8px; margin-bottom: 8px;">
                        
                        <span class="fw-bold">{{ $city->name }}</span>
                        <i class="fa-solid fa-chevron-right text-muted"></i>
                    </a>
                @endforeach
            </div>
        @endif

        <div class="mt-5 text-center">
            <a href="/" class="btn btn-link text-decoration-none text-white">
                <i class="fa-solid fa-arrow-left me-2"></i> Nova pretraga
            </a>
        </div>
        
    </div>
@endsection