@extends('layouts.app')

@section('title', 'Pegawai')

@php($hasFilters = ($filters['search'] ?? '') !== '' || ($filters['role'] ?? '') !== '')

@section('content')
<header class="console-head">
    <div>
        <h1>Pegawai</h1>
        <p class="console-meta">
            <strong>{{ $employees->total() }}</strong>
            {{ $hasFilters ? 'hasil filter' : 'akun terdaftar' }}
        </p>
    </div>
    <div class="console-head-actions">
        <a class="btn btn-primary" href="{{ route('admin.employees.create') }}">Tambah pegawai</a>
    </div>
</header>

<form class="toolbar" method="get" action="{{ route('admin.employees.index') }}" data-loading-form aria-controls="employee-directory-table">
    <div class="field-group">
        <label for="employee-search">Cari pegawai</label>
        <input
            id="employee-search"
            type="search"
            name="search"
            value="{{ $filters['search'] ?? '' }}"
            placeholder="Nama, NIP, atau email"
        >
    </div>
    <div class="field-group">
        <label for="employee-role">Peran</label>
        <select id="employee-role" name="role">
            <option value="">Semua peran</option>
            <option value="dosen" @selected(($filters['role'] ?? '') === 'dosen')>Dosen / Tendik</option>
            <option value="kaprodi" @selected(($filters['role'] ?? '') === 'kaprodi')>Kaprodi</option>
            <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>Admin</option>
        </select>
    </div>
    <button class="btn" type="submit" data-loading-label="Memuat">Terapkan</button>
    @if($hasFilters)
        <a class="reset-filter" href="{{ route('admin.employees.index') }}">Hapus filter</a>
    @endif
</form>

<div id="employee-directory-table" class="table-shell" data-loading-target aria-live="polite" aria-busy="false">
    <table class="employee-table">
        <caption class="visually-hidden">Daftar pegawai program studi</caption>
        <thead>
            <tr>
                <th scope="col">Pegawai</th>
                <th scope="col" class="col-nip">NIP</th>
                <th scope="col" class="col-role">Peran</th>
                <th scope="col" class="col-status">Status</th>
                <th scope="col" class="col-actions">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $employee)
                <tr>
                    <td class="col-name" data-label="Pegawai">
                        <div class="person">
                            <strong>{{ $employee->name }}</strong>
                            <span>{{ $employee->email }}</span>
                        </div>
                    </td>
                    <td class="col-nip" data-label="NIP">
                        @if($employee->employee_number)
                            <span class="data-mono">{{ $employee->employee_number }}</span>
                        @else
                            <span class="data-empty">Belum diisi</span>
                        @endif
                    </td>
                    <td class="col-role" data-label="Peran">{{ ['dosen' => 'Dosen / Tendik', 'kaprodi' => 'Kaprodi', 'admin' => 'Admin'][$employee->role] ?? $employee->role }}</td>
                    <td class="col-status" data-label="Status">
                        <span @class(['status', 'is-inactive' => ! $employee->is_active])>
                            {{ $employee->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="col-actions">
                        <div class="row-actions">
                            <a href="{{ route('admin.employees.edit', $employee) }}">Ubah</a>
                            @if($employee->is_active)
                                <form method="post" action="{{ route('admin.employees.destroy', $employee) }}" onsubmit="return confirm('Nonaktifkan akun ini?')">
                                    @csrf
                                    @method('delete')
                                    <button class="text-button" type="submit">Nonaktifkan</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="empty-cell" colspan="5">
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

    <footer class="table-footer">
        <p>Menampilkan {{ $employees->firstItem() ?? 0 }}–{{ $employees->lastItem() ?? 0 }} dari {{ $employees->total() }}</p>
        <nav class="pagination-controls" aria-label="Halaman daftar pegawai">
            @if($employees->previousPageUrl())
                <a href="{{ $employees->previousPageUrl() }}">Sebelumnya</a>
            @else
                <span aria-disabled="true">Sebelumnya</span>
            @endif
            <span class="current-page" aria-current="page">{{ $employees->currentPage() }}</span>
            @if($employees->nextPageUrl())
                <a href="{{ $employees->nextPageUrl() }}">Berikutnya</a>
            @else
                <span aria-disabled="true">Berikutnya</span>
            @endif
        </nav>
    </footer>
</div>
@endsection
