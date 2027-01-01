@extends('template')
@section('content')

<a href="/" class=" btn btn-primary"> Strona główna</button></a>
<h3>Upadek Metorytu</h3>


@if (isset($errorforms) && $errorforms != "")
<div class="alert alert-danger" role="alert">
    {{$errorforms}}
</div>
@endif

<div class="container">
    <form action="" method="Post">
        @csrf
        <div class="form-group">
            <label>Prędkość zderzenia (m/s)</label>
            <input type="text" name="sped1" class="form-control" placeholder="" value="{{$sped1}}">
        </div>

        <div class="form-group">
            <label>Promień (cm)</label>
            <input type="text" name="promien" class="form-control" placeholder="" value="{{$promien}}">
        </div>

        <div class="form-group">
            <input type="hidden" value="1" name="save" />

            <input type="submit" class="btn btn-info" value="Oblicz" />
        </div>
    </form>

    @if ($calco)

    {{$calco['m']}} <br />
    {{$calco['e']}} J<br />
    {{$calco['e2']}} <br />

    {{$calco['res']}} kg (U235)<br />
    {{$calco['res2']}} (U235)<br /><br />

    {{$calco['res3']}} Megaton TNT<br />

    @endif
</div>

@endsection('content')