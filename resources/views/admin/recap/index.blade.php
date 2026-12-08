@extends('layouts.app')

@section('title', 'Rekapitulasi Bulanan')

@section('content')
<header class="page-head">
    <div>
        <h1>Rekapitulasi bulanan</h1>
        <p class="page-meta">
            <span>Kehadiran dan izin yang disetujui per pegawai</span>
            <span class="mono">{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $month)->locale('id')->translatedFormat('F Y') }}</span>
        </p>
    </div>
</header>

<form class="filter-bar" method="get">
    <div class="field">
        <label for="month">Bulan rekap</label>
        <input id="month" type="month" name="month" value="{{ $month }}">
    </div>
    <button class="btn" type="submit">Tampilkan</button>
</form>

<dl class="summary">
    <div>
        <dt>Presensi tercatat</dt>
        <dd>{{ $attendanceCount }} <span>baris</span></dd>
    </div>
    <div>
        <dt>Pengajuan izin</dt>
        <dd>{{ $leaveCount }} <span>pengajuan</span></dd>
    </div>
</dl>

<div class="register">
    <table>
        <caption class="visually-hidden">Rekapitulasi kehadiran pegawai per bulan</caption>
        <thead>
            <tr>
                <th scope="col">Pegawai</th>
                <th scope="col" class="hide-sm">Peran</th>
                <th scope="col" class="align-right">Hari hadir</th>
                <th scope="col" class="align-right">Izin disetujui</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $employee)
                <tr>
                    <td>{{ $employee->name }}</td>
                    <td class="hide-sm">{{ ['dosen' => 'Dosen / tendik', 'kaprodi' => 'Kaprodi', 'admin' => 'Admin'][$employee->role] ?? $employee->role }}</td>
                    <td class="num align-right">{{ $employee->attendance_count }}</td>
                    <td class="num align-right">{{ $employee->approved_leave_count }}</td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="4">
                        <strong>Belum ada data pegawai.</strong>
                        <span>Tambahkan pegawai untuk mulai menyusun rekap.</span>
                        <a href="{{ route('admin.employees.create') }}">Tambah pegawai</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($employees->isNotEmpty())
            <tfoot>
                <tr>
                    <th scope="row">Total</th>
                    <td class="hide-sm"></td>
                    <td class="num align-right">{{ $employees->sum('attendance_count') }}</td>
                    <td class="num align-right">{{ $employees->sum('approved_leave_count') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
</div>
@endsection
