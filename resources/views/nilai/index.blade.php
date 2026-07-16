@extends('layouts.app')

@section('title', 'Data Nilai')
@section('page-title', 'Data Nilai')

@section('page-action')
    <a href="{{ route('nilai.create') }}" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm mr-1"></i> Tambah Nilai
    </a>
@endsection

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-filter mr-2"></i>Filter Data Nilai
        </h6>
    </div>
    <div class="card-body py-3">
        <form method="GET" action="{{ route('nilai.index') }}">
            <div class="form-row align-items-end">
                <div class="form-group col-md-3 mb-2">
                    <label class="small font-weight-bold">Mahasiswa</label>
                    <select name="mahasiswa_id" class="form-control form-control-sm">
                        <option value="">Semua Mahasiswa</option>
                        @foreach($mahasiswas as $mhs)
                            <option value="{{ $mhs->id }}" {{ request('mahasiswa_id') == $mhs->id ? 'selected' : '' }}>
                                {{ $mhs->nim }} - {{ $mhs->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <label class="small font-weight-bold">Semester</label>
                    <select name="semester" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        <option value="Ganjil" {{ request('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ request('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <label class="small font-weight-bold">Tahun Akademik</label>
                    <input type="number" name="tahun_akademik" value="{{ request('tahun_akademik') }}"
                           class="form-control form-control-sm" placeholder="2023">
                </div>
                <div class="form-group col-md-3 mb-2">
                    <label class="small font-weight-bold">Mata Kuliah</label>
                    <select name="kode_mk" class="form-control form-control-sm">
                        <option value="">Semua Mata Kuliah</option>
                        @foreach($matakuliahs as $mk)
                            <option value="{{ $mk->kode_mk }}" {{ request('kode_mk') == $mk->kode_mk ? 'selected' : '' }}>
                                {{ $mk->nama_mk }} ({{ $mk->kode_mk }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary btn-sm btn-block">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            @if(request()->hasAny(['mahasiswa_id','semester','tahun_akademik','kode_mk']))
                <a href="{{ route('nilai.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-times mr-1"></i>Reset Filter
                </a>
            @endif
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-chart-bar mr-2"></i>Daftar Nilai
        </h6>
        <span class="text-muted small">{{ $nilais->total() }} data ditemukan</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Nilai</th>
                        <th>Semester</th>
                        <th>Tahun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nilais as $nilai)
                    <tr>
                        <td>{{ $nilais->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="font-weight-bold">{{ $nilai->mahasiswa->nama ?? '-' }}</div>
                            <small class="text-muted">{{ $nilai->mahasiswa->nim ?? '-' }}</small>
                        </td>
                        <td>
                            <div class="font-weight-bold">{{ $nilai->nama_mk }}</div>
                            <small class="text-muted">{{ $nilai->kode_mk }}</small>
                        </td>
                        <td>{{ $nilai->sks }}</td>
                        <td>
                            <span class="badge badge-{{ $nilai->warna_badge ?? 'secondary' }}">
                                {{ $nilai->nilai_lengkap ?? $nilai->nilai_angka }}
                            </span>
                        </td>
                        <td>{{ $nilai->semester }}</td>
                        <td>{{ $nilai->tahun_akademik }}</td>
                        <td>
                            <a href="{{ route('nilai.edit', $nilai) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('nilai.destroy', $nilai) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Hapus data nilai ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="fas fa-search fa-2x mb-2 d-block"></i>
                            Tidak ada data nilai yang sesuai filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">
                Menampilkan {{ $nilais->firstItem() }}–{{ $nilais->lastItem() }} dari {{ $nilais->total() }} data
            </small>
            {{ $nilais->links() }}
        </div>
    </div>
</div>
@endsection
