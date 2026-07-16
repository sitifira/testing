@extends('layouts.app')

@section('title', 'Edit Nilai')
@section('page-title', 'Edit Nilai')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-warning">
            <i class="fas fa-edit mr-2"></i>Edit Nilai Mahasiswa
        </h6>
    </div>
    <div class="card-body">
        <form action="{{ route('nilai.update', $nilai) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Mahasiswa <span class="text-danger">*</span></label>
                    <select name="mahasiswa_id" class="form-control {{ $errors->has('mahasiswa_id') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Mahasiswa --</option>
                        @foreach($mahasiswas as $mhs)
                            <option value="{{ $mhs->id }}" {{ old('mahasiswa_id', $nilai->mahasiswa_id) == $mhs->id ? 'selected' : '' }}>
                                {{ $mhs->nim }} - {{ $mhs->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('mahasiswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group col-md-6">
                    <label>Mata Kuliah <span class="text-danger">*</span></label>
                    <select name="kode_mk" id="kode_mk" class="form-control {{ $errors->has('kode_mk') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach($matakuliahs as $mk)
                            <option value="{{ $mk['kode'] }}" data-nama="{{ $mk['nama'] }}" data-sks="{{ $mk['sks'] }}"
                                {{ old('kode_mk', $nilai->kode_mk) == $mk['kode'] ? 'selected' : '' }}>
                                {{ $mk['kode'] }} - {{ $mk['nama'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('kode_mk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Nama Mata Kuliah <span class="text-danger">*</span></label>
                    <input type="text" name="nama_mk" id="nama_mk"
                           value="{{ old('nama_mk', $nilai->nama_mk) }}"
                           class="form-control {{ $errors->has('nama_mk') ? 'is-invalid' : '' }}">
                    @error('nama_mk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group col-md-6">
                    <label>SKS <span class="text-danger">*</span></label>
                    <input type="number" name="sks" id="sks"
                           value="{{ old('sks', $nilai->sks) }}"
                           class="form-control {{ $errors->has('sks') ? 'is-invalid' : '' }}"
                           min="1" max="6">
                    @error('sks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Nilai Angka <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="nilai_angka"
                           value="{{ old('nilai_angka', $nilai->nilai_angka) }}"
                           class="form-control {{ $errors->has('nilai_angka') ? 'is-invalid' : '' }}"
                           min="0" max="100">
                    @error('nilai_angka')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group col-md-4">
                    <label>Semester <span class="text-danger">*</span></label>
                    <select name="semester" class="form-control {{ $errors->has('semester') ? 'is-invalid' : '' }}">
                        <option value="Ganjil" {{ old('semester', $nilai->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ old('semester', $nilai->semester) == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                    @error('semester')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group col-md-4">
                    <label>Tahun Akademik <span class="text-danger">*</span></label>
                    <input type="number" name="tahun_akademik"
                           value="{{ old('tahun_akademik', $nilai->tahun_akademik) }}"
                           class="form-control {{ $errors->has('tahun_akademik') ? 'is-invalid' : '' }}"
                           min="2000" max="{{ date('Y') }}">
                    @error('tahun_akademik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('nilai.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i> Perbarui Nilai
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('kode_mk');
    const namaInput = document.getElementById('nama_mk');
    const sksInput = document.getElementById('sks');

    function isiData() {
        const selected = select.options[select.selectedIndex];
        if (selected && selected.dataset.nama) {
            namaInput.value = selected.dataset.nama;
            sksInput.value = selected.dataset.sks;
        }
    }

    select.addEventListener('change', isiData);
    isiData();
});
</script>
@endpush
