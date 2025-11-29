@extends('layout')

@section('content')

<div class="container mt-4">
    <h3>Daftar Karyawan</h3>

    <table class="table table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Posisi</th>
                <th>Gaji</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pegawais as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->posisi }}</td>
                <td>{{ $p->gaji }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4">No data available.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
