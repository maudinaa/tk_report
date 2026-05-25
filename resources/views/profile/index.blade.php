@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center fw-bold">
                    <span><i class="fas fa-user-circle me-1 text-primary"></i> Detail Profil</span>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm px-3 fw-bold">
                        <i class="fas fa-edit me-1"></i> Edit Profil
                    </a>
                </div>
                <div class="card-body p-5">
                    <div class="row align-items-center">
                        
                        <div class="col-md-8 order-2 order-md-1 mt-4 mt-md-0">
                            <table class="table table-borderless table-sm mb-0" style="font-size: 1.05rem;">
                                <tbody>
                                    <tr>
                                        <td width="35%" class="text-muted fw-bold">Nama Lengkap</td>
                                        <td width="5%">:</td>
                                        <td class="fw-semibold text-dark">{{ $user->name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted fw-bold">NIP</td>
                                        <td>:</td>
                                        <td class="text-dark">{{ $user->nip ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted fw-bold">Tempat/Tgl Lahir</td>
                                        <td>:</td>
                                        <td class="text-dark">
                                            {{ $user->tempat_lahir ?? '-' }}, 
                                            {{ $user->tanggal_lahir ? \Carbon\Carbon::parse($user->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted fw-bold">Agama</td>
                                        <td>:</td>
                                        <td class="text-dark">{{ $user->agama ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted fw-bold">Email</td>
                                        <td>:</td>
                                        <td class="text-dark">{{ $user->email }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted fw-bold">Telepon / HP</td>
                                        <td>:</td>
                                        <td class="text-dark">{{ $user->no_hp ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted fw-bold align-top">Alamat</td>
                                        <td class="align-top">:</td>
                                        <td class="text-dark">{{ $user->alamat ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-4 order-1 order-md-2 text-center">
                            @if($user->foto_profil)
                                <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Foto Profil" class="img-thumbnail shadow-sm" style="width: 180px; height: 180px; object-fit: cover; border-radius: 10px;">
                            @else
                                <div class="bg-info text-white d-flex align-items-center justify-content-center shadow-sm mx-auto" 
                                     style="width: 180px; height: 180px; font-size: 65px; border-radius: 10px; font-weight: bold;">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection