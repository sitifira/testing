@extends('layouts.app')

@section('title', 'Detail Prodi')
@section('page-title', 'Detail Program Studi')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-university mr-2"></i>{{ $prodi->nama_prodi }}
        </h6>
        <a href="{{ route('prodi.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="180">Kode Prodi</th>
                        <td>{{ $prodi->kode_prodi }}</td>
                    </tr>
                    <tr>
                        <th>Nama Prodi</th>
                        <td>{{ $prodi->nama_prodi }}</td>
                    </tr>
                    <tr>
                        <th>Jenjang</th>
                        <td>{{ $prodi->jenjang }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge badge-{{ $prodi->status === 'aktif' ? 'success' : 'secondary' }}">
                                {{ ucfirst($prodi->status) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="font-weight-bold text-gray-800">Daftar Mahasiswa</h6>
                @if($mahasiswas->count())
                    <ul class="list-group">
                        @foreach($mahasiswas as $mhs)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="font-weight-bold">{{ $mhs->nama }}</div>
                                    <small class="text-muted">{{ $mhs->nim }}</small>
                                </div>
                                <span class="badge badge-info">{{ $mhs->status }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-3">
                        {{ $mahasiswas->links() }}
                    </div>
                @else
                    <div class="alert alert-secondary mb-0">Belum ada mahasiswa pada prodi ini.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
