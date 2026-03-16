@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Tambah Media Massa</h3>
    <form action="{{ route('media.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Media</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Link Media</label>
            <input type="text" name="link_media" class="form-control">
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Periode</label>
            <input type="text" name="periode" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
