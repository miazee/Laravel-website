@extends('layouts.app')

@section('content')

<!-- Bootstrap Slider / Carousel -->
<div id="homeSlider" class="carousel slide mb-4"
     data-bs-ride="carousel"
     data-bs-interval="2000"
     data-bs-pause="hover">

    <!-- Indicators -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="2"></button>
    </div>

    <!-- Slides -->
    <div class="carousel-inner">

        <div class="carousel-item active">
            <img src="{{ asset('images/slide-1.jpg') }}" class="d-block w-100" style="height:450px; object-fit:cover;">
        </div>

        <div class="carousel-item">
            <img src="{{ asset('images/slide-2.jpg') }}" class="d-block w-100" style="height:450px; object-fit:cover;">
        </div>

        <div class="carousel-item">
            <img src="{{ asset('images/slide-3.jpg') }}" class="d-block w-100" style="height:450px; object-fit:cover;">
        </div>

    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#homeSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#homeSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>

<h1>Welcome to Our Demo Website</h1>
<p>This is a sample home page built with Laravel 10.</p>

@endsection
