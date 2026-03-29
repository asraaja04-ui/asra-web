@extends('layout.app')

@section('hero-bg', asset('images/galeri.jpg'))

@section('content')

<section class="hero">
    <h1>Galeri Ramadhan</h1>
</section>

<div class="container">

<div class="grid gallery">

<!-- FOTO -->
<div class="gallery-item">
    <img src="{{ asset('images/foto1.jpg') }}">
</div>

<div class="gallery-item">
    <img src="{{ asset('images/foto2.jpg') }}">
</div>
<div class="gallery-item">
    <img src="{{ asset('images/galeri.jpg') }}">
</div>
<div class="gallery-item">
    <img src="{{ asset('images/trawih.jpeg') }}">
</div>

<!-- VIDEO AUTO LOOP -->
<div class="gallery-item">
    <video autoplay muted loop>
        <source src="{{ asset('videos/video1.mp4') }}" type="video/mp4">
    </video>
</div>
<div class="gallery-item">
    <video autoplay muted loop>
        <source src="{{ asset('videos/mm.mp4') }}" type="video/mp4">
    </video>
</div>
</div>

</div>

@endsection