@extends('layout.app')

@section('hero-bg', asset('images/kegiatan.jpg'))

@section('content')

<section class="hero">
    <div>
    <h1>Kegiatan Ramadhan</h1>
    <p>Story Of Ramadhan</p>
</div>
</section>

<div class="container">

<div class="grid">

@foreach($kegiatan as $item)
<div class="card">

    <img src="{{ asset('images/'.$item->foto) }}">

    <h3>{{ $item->judul }}</h3>
    <p>{{ $item->deskripsi }}</p>

</div>
@endforeach

</div>

</div>

@endsection