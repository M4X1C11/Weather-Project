@extends('layout') 

@section('content')
    <div class="search-container text-start" style="max-width: 600px; margin: 0 auto;">
        
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #e6edf3;">
                <i class="fa-solid fa-location-dot me-2" style="color: #00bfff;"></i>
                {{ $city_object->name }} 
            </h2>
            <p class="text-white mb-0">Vremenska prognoza za naredne dane</p>
        </div>
        
        <hr class="text-white opacity-25 mb-4">
        

        <div class="list-group list-group-flush">
            
            @forelse ($prognoze as $forecast)
                
                @php
                    $boja = \App\Http\forecastHelper::getColorByTemperature($forecast->temperature);
                    $ikonica = \App\Http\forecastHelper::getIconByWeatherType($forecast->weather_type);
                    $datum = \Carbon\Carbon::parse($forecast->forecast_date)->format('d.m.Y');
                @endphp

                <div class="d-flex justify-content-between align-items-center p-3 mb-3 shadow-sm" 
                     style="background-color: rgba(255, 255, 255, 0.05); border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                    
                    <div class="d-flex align-items-center">
                        <div class="me-3 text-center" style="width: 40px;">
                            <i class="fa-regular fa-calendar text-white"></i>
                        </div>
                        <div>
                            <span class="d-block fw-bold text-white">{{ $datum }}</span>
                            <span class="small text-white text-uppercase">{{ $forecast->weather_type }}</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <i class="fa-solid {{ $ikonica }} me-3 fa-2x" style="color: #e6edf3;"></i>
                        <span class="fw-bold" style="font-size: 1.5rem; color: {{ $boja }}; text-shadow: 0 0 15px {{ $boja }};">
                            {{ $forecast->temperature }}°
                        </span>
                    </div>

                </div>

            @empty
                <div class="text-center py-5 text-white">
                    <p>Nema podataka za ovaj grad.</p>
                </div>
            @endforelse

        </div>

        <div class="mt-5 text-center">
            <a href="/" class="btn btn-link text-decoration-none text-white">
                <i class="fa-solid fa-arrow-left me-2"></i> Nova pretraga
            </a>
        </div>
        
    </div>
@endsection