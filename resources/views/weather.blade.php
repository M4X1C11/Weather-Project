@foreach ($prognoza as $grad => $temperatura)
   
<p>Trenutna temperatura je {{$temperatura}} u gradu {{$grad}}</p>

@endforeach