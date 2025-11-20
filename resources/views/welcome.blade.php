@extends('layout') 

@section('content')

 @if(isset($userFavourites) && count($userFavourites) > 0)
    <div class="search-container mb-4">

        <h1 style="margin-bottom: 15px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#ff8c00" class="bi bi-star-fill" viewBox="0 0 16 16">
                <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.32-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.63.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
            </svg>
            <span class="align-middle">Favourites</span>
        </h1>

        @foreach($userFavourites as $fav)
            @php
                $ikonica = \App\Http\forecastHelper::getIconByWeatherType(
                    optional($fav->city->todaysForecast)->weather_type
                );
            @endphp

            <p class="text-white" style="font-size: 1.1rem;">
                <i class="fa-solid {{ $ikonica }}" style="color:#ff8c00; margin-right:6px;"></i>
                <strong>{{ $fav->city->name }}</strong> — 
                {{ optional($fav->city->todaysForecast)->temperature ?? '—' }}°C
            </p>
        @endforeach

    </div>
@endif



    <div class="search-container">
        
        <h1>
            <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-house-fill" viewBox="0 0 16 16">
              <path d="M7.293 1.023a1 1 0 0 1 1.414 0l6.364 6.364a1 1 0 0 1 .293.707V15a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V8.09a1 1 0 0 1 .293-.707L7.293 1.023z"/>
            </svg>
            <span class="align-middle">Pronadji grad</span>
        </h1>
        
        <form method="GET" action="{{ route('city.search_results') }}" autocomplete="off">
            
            <div class="mb-4">
                <input type="text" 
                       name="city" 
                       class="form-control" 
                       placeholder="Unesite ime grada"
                       autocomplete="off">
                
                @if (session('error'))
                    <div class="text-danger text-start mt-2">{{ session('error') }}</div>
                @endif

                @error('city')
                    <div class="text-danger text-start mt-2">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                  <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.148.243.297.48.457.712l3.774 3.774a1 1 0 0 0 1.414-1.414l-3.774-3.774a1.01 1.01 0 0 0-.712-.457zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                </svg>
                Pronadji
            </button>
        </form>
        
    </div>

@endsection
