@extends('layouts.app')

@section('content')
<h1>Gallery Page</h1>
<p>Product</p>

<div class="row">
    <div class="col-md-4">
        <img src="{{ asset('images/solar.png') }}" class="img-fluid rounded shadow">
    </div>

    <div class="col-md-4">
        <img src="{{ asset('images/solar.png') }}" class="img-fluid rounded shadow">
    </div>

    <div class="col-md-4">
        <img src="{{ asset('images/solar.png') }}" class="img-fluid rounded shadow">
    </div>
</div>
@endsection