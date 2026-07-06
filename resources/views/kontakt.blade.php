@extends('layouts.glavni')

@section('sadrzaj')
<h1>{{ $naslov }}</h1>
<p>Ukoliko imate bilo kakvih pitanja, pišite nam na službeni email:</p>
<ul>
    <li><strong>Email:</strong> {{ $email }}</li>
</ul>
@endsection