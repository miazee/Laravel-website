@extends('layouts.app')

@section('content')

<div class="row">
    <!-- Image Section -->
    <div class="col-md-5">
        <img src="{{ asset('images/solar.png') }}" class="img-fluid rounded shadow">
        <!--
        <img src="https://via.placeholder.com/450x350"
             class="img-fluid rounded shadow"
             alt="About Image">
        -->
    </div>

    <!-- Text Section -->
    <div class="col-md-7">
        <h1>About Our Company</h1>
        <p>
            We are a creative web development agency providing modern, clean and professional digital solutions.
            Our goal is to create user-friendly and high-performance websites that help businesses grow online.
        </p>

        <h4>Who We Are</h4>
        <p>
            Our team consists of talented designers, developers, and digital marketers.  
            With years of experience in the industry, we are committed to delivering top-quality work.
        </p>

        <h4>Our Mission</h4>
        <p>
            To empower individuals and companies by building efficient, visually appealing and secure web solutions
            using modern technologies like Laravel, Vue.js, and Tailwind CSS.
        </p>

        <h4>Our Vision</h4>
        <p>
            To become one of the leading IT solution providers with a strong global presence.
        </p>
    </div>
</div>

@endsection
