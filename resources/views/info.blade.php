@extends('template')
@section('content')
<br />
<div class="container">
    <a href="/"><button type="button" class="btn btn-primary">Strona główna</button></a>
    <a href="/fuel-1tona"><button type="button" class="btn btn-primary">1 tona paliwa możliwości</button></a>
    <a href="/calcforce"><button type="button" class="btn btn-primary">Potrzebna siła do rozpędzania statku</button></a>
    <a href="/relativity"><button type="button" class="btn btn-primary">Wielkość relatiwistyczna</button></a>
    <a href="/metforce"><button type="button" class="btn btn-primary">Metoryt <> Ilość uranu</button></a>
</div>


<div class="container">
    @if ($id == 1)
    @include("info1");
    @endif
    @if ($id == 2)
    @include("info2");
    @endif
</div>

@endsection('content')