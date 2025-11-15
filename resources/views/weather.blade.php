@foreach ($prognoza as $weather)
   
<p>Trenutna temperatura je {{$weather->temperature}} u gradu {{$weather->city->name}}</p>

@endforeach