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

        @if (session('error'))
            <div class="alert alert-danger text-center" role="alert" style="border-radius: 8px; margin-bottom: 20px;">
                {{ session('error') }}
                <p class="mt-2 mb-0">
                    <a href="{{ route('login') }}" class="alert-link fw-bold" style="color: #ff8c00;">
                        KLIKNITE OVDE ZA LOGIN
                    </a>
                </p>
            </div>
        @endif
        
        @if ($cities->isEmpty())
            <div class="text-center py-5 text-white">
                <p>Nijedan grad sa tim nazivom nije pronađen.</p>
            </div>
        @else
            <div class="list-group">
                @foreach ($cities as $city)
                    <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                        style="background-color: rgba(255, 255, 255, 0.05); color: #fff; border-color: rgba(255, 255, 255, 0.1); border-radius: 8px; margin-bottom: 8px; padding: 12px 15px;">
                        
                        <a href="{{ route('forecast.permalink', ['city' => $city->name]) }}" 
                           class="text-decoration-none text-white fw-bold me-auto" 
                           style="flex-grow: 1;">
                           {{ $city->name }}
                        </a>
                                <form action="{{ Auth::check() && in_array($city->id, $userFavourites) ? route('city.unfavourite', ['city' => $city->id]) : route('city.favourite', ['city' => $city->id]) }}" method="GET" style="margin: 0;">
                                 <button type="submit" class="btn p-2 me-2" style="background: none; border: none; outline: none; box-shadow: none;">
        
                                       @if (Auth::check() && in_array($city->id, $userFavourites))
                                           <i class="fa-solid fa-heart fa-lg" style="color: #b81919;"></i>
                                       @else
                                           <i class="fa-regular fa-heart fa-lg" style="color: #fff;"></i>
                                       @endif

                                   </button>
                                </form>
                        
                        <i class="fa-solid fa-chevron-right text-muted"></i>
                    </div>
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