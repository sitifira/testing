@extends('layouts.app')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Detail Mahasiswa</h6>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 text-center">
                    {{-- Tampilkan foto mahasiswa --}}
                    @if($mahasiswa->foto)
                        <img src="{{ Storage::url($mahasiswa->foto) }}"
                             alt="Foto {{ $mahasiswa->nama }}"
                             class="rounded-circle" width="150" height="150" style="object-fit:cover">
                    @else
                        <img src="{{ asset('vendor/startbootstrap-sb-admin-2/img/undraw_profile.svg') }}"
                             alt="No Photo" class="rounded-circle" width="150" height="150" style="object-fit:cover">
                    @endif
                </div>
                <div class="col-md-9">
                    <h4 class="mb-3">{{ $mahasiswa->nama }}</h4>
                    <table class="table table-borderless">
                        <tr>
                            <th width="180">NIM</th>
                            <td>{{ $mahasiswa->nim }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $mahasiswa->email }}</td>
                        </tr>
                        <tr>
                            <th>Program Studi</th>
                            <td>{{ $mahasiswa->prodi->nama_prodi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Angkatan</th>
                            <td>{{ $mahasiswa->angkatan }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>{{ $mahasiswa->status }}</td>
                        </tr>
                        <tr>
                            <th>No. HP</th>
                            <td>{{ $mahasiswa->no_hp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $mahasiswa->alamat ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
