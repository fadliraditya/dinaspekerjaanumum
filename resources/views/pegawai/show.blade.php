@extends('layouts.app')

@section('title', 'Detail Pegawai - Dinas Pekerjaan Umum')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user me-2"></i>Detail Pegawai
                </h5>
                <div>
                    {{-- <a href="{{ route('pegawai.edit', $pegawai->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a> --}}
                    <a href="{{ route('pegawai.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">NIK:</td>
                                <td>{{ $pegawai->nik }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Nama Lengkap:</td>
                                <td>{{ $pegawai->nama }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Jabatan:</td>
                                <td>{{ $pegawai->jabatan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Divisi:</td>
                                <td>{{ $pegawai->divisi ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Telepon:</td>
                                <td>{{ $pegawai->telepon ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Email:</td>
                                <td>{{ $pegawai->email ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tanggal Lahir:</td>
                                <td>{{ $pegawai->tanggal_lahir ? $pegawai->tanggal_lahir->format('d/m/Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Jenis Kelamin:</td>
                                <td>
                                    @if($pegawai->jenis_kelamin == 'L')
                                        Laki-laki
                                    @elseif($pegawai->jenis_kelamin == 'P')
                                        Perempuan
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                @if($pegawai->alamat)
                <div class="mt-3">
                    <h6 class="fw-bold">Alamat:</h6>
                    <p class="text-muted">{{ $pegawai->alamat }}</p>
                </div>
                @endif
                
                <div class="mt-4">
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>
                        Dibuat: {{ $pegawai->created_at->format('d/m/Y H:i') }} | 
                        Diperbarui: {{ $pegawai->updated_at->format('d/m/Y H:i') }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
