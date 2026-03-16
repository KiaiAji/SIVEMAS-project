@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Verifikasi Faktual Media Massa</h3>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Nama Media:</strong> {{ $media->nama }}</p>
            <p><strong>Link Media:</strong> {{ $media->link_media ?? '-' }}</p>
            <p><strong>Alamat:</strong> {{ $media->alamat ?? '-' }}</p>
            <p><strong>Periode Kerja Sama:</strong> {{ $media->periode ?? '-' }}</p>
        </div>
    </div>

    {{-- FORM CEKLIST --}}
    <form action="{{ route('media.dokumen.update', $media->id) }}" method="POST">
        @csrf
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Uraian Dokumen</th>
                    <th class="text-center" style="width:100px;">Ada</th>
                    <th class="text-center" style="width:100px;">Tidak</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($media->dokumen as $i => $dok)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $dok->nama_dokumen }}</td>
                    <td class="text-center">
                        <input type="radio"
                               name="dokumen[{{ $dok->id }}]"
                               value="ada"
                               {{ $dok->status == 'ada' ? 'checked' : '' }}>
                    </td>
                    <td class="text-center">
                        <input type="radio"
                               name="dokumen[{{ $dok->id }}]"
                               value="tidak"
                               {{ $dok->status == 'tidak' ? 'checked' : '' }}>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('media.index') }}" class="btn btn-secondary">← Kembali</a>
            <div>
                <button type="submit" class="btn btn-primary">💾 Simpan Checklist</button>
                <a href="{{ route('media.laporan.pdf', $media->id) }}" class="btn btn-success" target="_blank">🖨 Cetak PDF</a>
            </div>
        </div>
    </form>
</div>
@endsection
