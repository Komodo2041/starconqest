@extends('template')
@section('content')

<a href="/" class=" btn btn-primary"> Strona główna</button></a>
<h3>Potrzeby energetyczne</h3>
(BEZ EFEKTÓW RELATYWISTYCZNYCH - te zwiekszają potrzebne paliwo)

@if (isset($errorforms) && $errorforms != "")
<div class="alert alert-danger" role="alert">
    {{$errorforms}}
</div>
@endif

<div class="container">
    <form action="" method="Post">
        @csrf
        <div class="form-group">
            <label>Prędkość wyrzutu (km/s)</label>
            <input type="text" name="sped1" class="form-control" placeholder="" value="{{$sped1}}">
        </div>

        <div class="form-group">
            <label>Masa (tona)</label>
            <input type="text" name="masa" class="form-control" placeholder="" value="{{$masa}}">
        </div>

        <div class="form-group">
            <input type="hidden" value="1" name="save" />

            <input type="submit" class="btn btn-info" value="Oblicz" />
        </div>
    </form>

    @if ($calco)
    <h4>Masa</h4>
    {{$calco['res']}} J <br />
    {{$calco['res2']}} <br />
    {{$calco['res3']}} kg (U235)<br />
    {{$calco['res4']}} (U235)<br />
    @endif
</div>

@endsection('content')