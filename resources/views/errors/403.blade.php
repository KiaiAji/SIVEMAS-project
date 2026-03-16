@extends('layouts.app')

@section('content')
<div class="container text-center">
    <h1 class="display-5 text-danger">403 - Akses Ditolak</h1>
    <p>Anda tidak memiliki izin untuk membuka halaman ini.</p>
    <a href="{{ route('media.index') }}" class="btn btn-primary">Kembali ke Beranda</a>
</div>
@endsection
