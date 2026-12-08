@extends('layouts.app')

@section('title', 'Pegawai')

@php($hasFilters = ($filters['search'] ?? '') !== '' || ($filters['role'] ?? '') !== '')

@section('content')
<header class="page-head">
    <div>
        <h1>Pegawai</h1>
        <p class="page-meta">
            <span><strong>{{ $employees->total() }}</strong> {{ $hasFilters ? 'hasil filter' : 'akun terdaftar' }}</span>
            <span>Dosen, tendik, Kaprodi, dan administrator prodi.</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn btn--primary" href="{{ route('admin.employees.create') }}">Tambah pegawai</a>
    </div>
</header>

<form class="filter-bar" method="get" action="{{ route('admin.employees.index') }}" data-loading-form aria-controls="employee-table">
    <div class="field">
        <label for="employee-search">Cari pegawai</label>
        <input id="employee-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nama, NIP, atau email">
    </div>
    <div class="field">
        <label for="employee-role">Peran</label>
        <select id="employee-role" name="role">
            <option value="">Semua peran</option>
            <option value="dosen" @selected(($filters['role'] ?? '') === 'dosen')>Dosen / tendik</option>
            <option value="kaprodi" @selected(($filters['role'] ?? '') === 'kaprodi')>Kaprodi</option>
            <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>Admin</option>
        </select>
    </div>
    <button class="btn" type="submit" data-loading-label="Memuat">Terapkan</button>
    @if($hasFilters)
        <a class="text-link" href="{{ route('admin.employees.index') }}">Hapus filter</a>
    @endif
</form>

<div class="register" id="employee-table" data-loading-target aria-live="polite" aria-busy="false">
    <table>
        <caption class="visually-hidden">Daftar pegawai program studi</caption>
        <thead>
            <tr>
                <th scope="col">Pegawai</th>
                <th scope="col" class="hide-sm">NIP</th>
                <th scope="col">Peran</th>
                <th scope="col">Status</th>
                <th scope="col" class="align-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $employee)
                <tr>
                    <td>
                        <div class="person">
                            <strong>{{ $employee->name }}</strong>
                            <span>{{ $employee->email }}</span>
                        </div>
                    </td>
                    <td class="hide-sm">
                        @if($employee->employee_number)
                            <span class="ref">{{ $employee->employee_number }}</span>
                        @else
                            <span class="muted">Belum diisi</span>
                        @endif
                    </td>
                    <td>{{ ['dosen' => 'Dosen / tendik', 'kaprodi' => 'Kaprodi', 'admin' => 'Admin'][$employee->role] ?? $employee->role }}</td>
                    <td><x-status :value="$employee->is_active ? 'aktif' : 'nonaktif'" /></td>
                    <td class="align-right">
                        <div class="actions">
                            <a class="text-link" href="{{ route('admin.employees.edit', $employee) }}">Ubah</a>
                            @if($employee->is_active)
                                <form method="post" action="{{ route('admin.employees.destroy', $employee) }}" onsubmit="return confirm('Nonaktifkan akun ini?')">
                                    @csrf
                                    @method('delete')
                                    <button class="text-link text-link--danger" type="submit">Nonaktifkan</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="5">
                        @if($hasFilters)
                            <strong>Tidak ada pegawai yang cocok.</strong>
                            <span>Coba kata kunci lain atau hapus filter.</span>
                            <a href="{{ route('admin.employees.index') }}">Tampilkan semua pegawai</a>
                        @else
                            <strong>Belum ada pegawai.</strong>
                            <span>Tambahkan akun pertama untuk program studi.</span>
                            <a href="{{ route('admin.employees.create') }}">Tambah pegawai</a>
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <footer class="table-foot">
        <p>Menampilkan {{ $employees->firstItem() ?? 0 }}–{{ $employees->lastItem() ?? 0 }} dari {{ $employees->total() }}</p>
        @include('partials.pagination', ['paginator' => $employees])
    </footer>
</div>
@endsection
