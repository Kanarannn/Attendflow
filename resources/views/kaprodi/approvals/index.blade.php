@extends('layouts.app')

@section('title', 'Persetujuan Pengajuan')

@section('content')
<header class="page-head">
    <div>
        <h1>Antrian persetujuan</h1>
        <p class="page-meta">
            <span><strong>{{ $leaveRequests->total() }}</strong> pengajuan menunggu keputusan</span>
            <span>Buka satu pengajuan untuk membaca lampiran dan jadwal pengganti.</span>
        </p>
    </div>
</header>

<div class="register">
    <table>
        <caption class="visually-hidden">Pengajuan yang menunggu persetujuan</caption>
        <thead>
            <tr>
                <th scope="col">Ref.</th>
                <th scope="col">Pegawai</th>
                <th scope="col">Kategori</th>
                <th scope="col">Periode</th>
                <th scope="col" class="hide-sm">Diajukan</th>
                <th scope="col" class="align-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaveRequests as $leave)
                <tr>
                    <td class="ref">IZN-{{ str_pad($leave->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>
                        <div class="person">
                            <strong>{{ $leave->user->name }}</strong>
                            <span>{{ $leave->user->employee_number ?: 'NIP belum diisi' }}</span>
                        </div>
                    </td>
                    <td>{{ $leave->category->name }}</td>
                    <td class="num">{{ $leave->start_date->format('d M') }} – {{ $leave->end_date->format('d M Y') }}</td>
                    <td class="muted hide-sm">{{ $leave->created_at->format('d M Y') }}</td>
                    <td class="align-right">
                        <div class="actions">
                            <a class="text-link" href="{{ route('kaprodi.approvals.show', $leave) }}">Tinjau</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="6">
                        <strong>Tidak ada pengajuan yang menunggu.</strong>
                        <span>Antrian akan terisi saat dosen atau tendik mengirim pengajuan baru.</span>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <footer class="table-foot">
        <p>Menampilkan {{ $leaveRequests->firstItem() ?? 0 }}–{{ $leaveRequests->lastItem() ?? 0 }} dari {{ $leaveRequests->total() }}</p>
        @include('partials.pagination', ['paginator' => $leaveRequests])
    </footer>
</div>
@endsection
