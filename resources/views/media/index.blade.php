@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Data Media Massa</h3>
    <a href="{{ route('media.create') }}" class="btn btn-primary mb-3">+ Tambah Media</a>

    <table class="table table-bordered">
        <thead><tr><th>No</th><th>Nama</th><th>Link</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($media as $i => $m)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $m->nama }}</td>
                <td>{{ $m->link_media }}</td>
                <td><a href="{{ route('media.show', $m->id) }}" class="btn btn-sm btn-info">Detail</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
