@extends('layouts.mahasiswa')

@section('title', 'Halaman Mahasiswa')

@section('content')
<div class="container mt-4">
    <h3>Data Mahasiswa</h3>

    @auth
        <p>Halo, {{ Auth::user()->name }}!</p>
    @endauth

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>SKS</th>
                <th>IPK</th>
                <th>Status</th>
                <th>Kategori</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($mahasiswas as $mhs)

                {{-- ⭐ Logika IPK --}}
                @php
                    $isStar = $mhs['ipk'] > 3.50 ? '⭐' : '';

                    $status = $mhs['sks'] < 144 ? 'Belum Lulus' : 'Lulus';

                    if ($mhs['sks'] < 80) $kategori = 'Mahasiswa Baru';
                    elseif ($mhs['sks'] < 140) $kategori = 'Mahasiswa Madya';
                    else $kategori = 'Mahasiswa Akhir';
                @endphp

                <tr>
                    <td>{{ $mhs['nim'] }}</td>
                    <td>{{ $mhs['nama'] }} {{ $isStar }}</td>
                    <td>{{ $mhs['prodi'] }}</td>
                    <td>{{ $mhs['sks'] }}</td>
                    <td>{{ $mhs['ipk'] }}</td>
                    <td>{{ $status }}</td>
                    <td>{{ $kategori }}</td>
                </tr>

            @endforeach
        </tbody>
    </table>
</div>
@endsection
