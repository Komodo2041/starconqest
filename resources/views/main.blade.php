@extends('template')
@section('content')

<h3>Obliczenia kosmiczne</h3>

<div class="container">
   <a href="/fuel-1tona"><button type="button" class="btn btn-primary">1 tona paliwa możliwości</button></a>
   <a href="/calcforce"><button type="button" class="btn btn-primary">Potrzebna siła do rozpędzania statku</button></a>
   <a href="/relativity"><button type="button" class="btn btn-primary">Wielkość relatiwistyczna</button></a>
   <a href="/metforce"><button type="button" class="btn btn-primary">Metoryt <> Ilość uranu</button></a>
   <br /><br /><br />
   <h3>Pytanie SI</h3>
   <a href="/info/1">Co by było gdyby Asteroida Chicxulub uderzyła w księżyc?</a><br />
   <a href="/info/2">Czym jest Efekt Jarkowskiego?</a>
</div>



@endsection('content')