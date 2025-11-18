@extends('admin.layout')

@section('content')
    


<div class="card mb-4"> 
    <div class="card-header">
        <h5 class="mb-0">Kreiranje novog forecasta</h5> 
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('forecast.create') }}">
            @csrf

            <div class="row g-3 align-items-end"> 
                <div class="col-md-3"> 
                    <label for="city_id" class="form-label">Odaberite grad:</label>
                    <select name="city_id" id="city_id" class="form-select">
                        @foreach (\App\Models\CitiesModel::all() as $city)
                            <option value="{{ $city->id }}">{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3"> 
                    <label for="temperature" class="form-label">Unesite temperaturu:</label>
                    <input type="number" name="temperature" id="temperature" class="form-control" placeholder="Temperatura" required>
                </div>

                <div class="col-md-3"> 
                    <label for="weather_type" class="form-label">Tip vremena:</label>
                    <select name="weather_type" id="weather_type" class="form-select">
                        @foreach (\App\Models\ForecastModel::WEATHERS as $weather)
                            <option value="{{ $weather }}">{{ $weather }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3"> 
                    <label for="probability" class="form-label">Šansa za padavine:</label>
                    <input type="number" name="probability" id="probability" class="form-control" placeholder="Šansa (%)" min="0" max="100">
                </div>

                <div class="col-md-3"> 
                    <label for="forecast_date" class="form-label">Datum:</label>
                    <input type="date" name="forecast_date" id="forecast_date" class="form-control" required>
                </div>
                
                <div class="col-md-auto"> 
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-cloud-arrow-up me-2"></i>Snimi
                    </button>
                </div>
            </div> 
        </form>
    </div> 
</div> 



<div class="container mt-4">
    <div class="row justify-content-center">

        <div class="d-flex flex-wrap gap-4 justify-content-center"> 
    
            @foreach (\App\Models\CitiesModel::all() as $city)

                <div class="card shadow-sm" style="width: 18rem;">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fa-solid fa-city me-2"></i>{{ $city->name }}
                        </h5>
                    </div>

                    <ul class="list-group list-group-flush"> 
                    
                        @foreach ($city->forecasts as $forecast)

                            @php
                                $boja = \App\Http\forecastHelper::getColorByTemperature($forecast->temperature);
                                $ikonica = \App\Http\forecastHelper::getIconByWeatherType($forecast->weather_type);
                            @endphp

                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                
                                <small class="text-muted">
                                    <i class="fa-regular fa-calendar-alt me-1"></i> 
                                    {{ \Carbon\Carbon::parse($forecast->forecast_date)->format('d.m.Y.') }}
                                </small>
                                
                                <i class="fa-solid {{ $ikonica }} me-2"></i> 
                                <span style="color: {{ $boja }}; font-weight: bold;"> 
                                    
                                    {{ $forecast->temperature }}°C
                                </span>
                                
                            </li>
                        @endforeach

                        @if ($city->forecasts->isEmpty())
                            <li class="list-group-item text-center text-muted">
                                Nema unesenih prognoza za ovaj grad.
                            </li>
                        @endif
                        
                    </ul> 

                </div>

            @endforeach
        
        </div>
        
    </div>
</div>

@endsection