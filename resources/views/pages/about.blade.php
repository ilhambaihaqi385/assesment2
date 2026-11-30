@extends('layouts.master')

@section('konten')
<div class="card">
    <div class="card-header">Tentang Kami</div>
    <div class="card-body">
        <p><strong>Nama:</strong> {{ $nama }}</p>
        <p><strong>NIM:</strong> {{ $nim }}</p>
        <p><strong>Kelas:</strong> {{ $kelas }}</p>
    </div>
</div>
@endsection