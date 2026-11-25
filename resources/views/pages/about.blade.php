
@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h3>
        Selamat datang!!
        Perkenalkan saya {{ $nama }}, dari kelas {{ $kelas }}
        dengan NIM {{ $nim }}
    </h3>
</div>
@endsection
