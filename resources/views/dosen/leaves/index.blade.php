@extends('layouts.app')

@section('title', 'Pengajuan Izin')

@section('content')
<header class="page-head">
    <div>
        <h1>Pengajuan izin</h1>
        <p class="page-meta">
            <span><strong>{{ $leaveRequests->total() }}</strong> pengajuan tercatat</span>
            <span>Hanya pengajuan yang menunggu keputusan dapat diubah.</span>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn btn--primary" href="{{ route('dosen.leaves.create') }}">Buat pengajuan</a>
    </div>
</header>

<div class="register">
    <table>
        <caption class="visually-hidden">Daftar pengajuan izin Anda</caption>
        <thead>
            <tr>
                <th scope="col">Ref.</th>
                <th scope="col">Kategori</th>
                <th scope="col">Periode</th>
                <th scope="col" class="hide-sm">Diajukan</th>
                <th scope="col">Status</th>
                <th scope="col" class="align-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaveRequests as $leave)
                <tr>
                    <td class="ref">IZN-{{ str_pad($leave->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $leave->category->name }}</td>
                    <td class="num">{{ $leave->start_date->format('d M') }} – {{ $leave->end_date->format('d M Y') }}</td>
                    <td class="muted hide-sm">{{ $leave->created_at->format('d M Y') }}</td>
                    <td><x-status :value="$leave->status" /></td>
                    <td class="align-right">
                        <div class="actions">
                            @if($leave->status === 'menunggu_kaprodi')
                                <a class="text-link" href="{{ route('dosen.leaves.edit', $leave) }}">Ubah</a>
                                <form method="post" action="{{ route('dosen.leaves.destroy', $leave) }}" onsubmit="return confirm('Hapus pengajuan ini?')">
                                    @csrf
                                    @method('delete')
                                    <button class="text-link text-link--danger" type="submit">Hapus</button>
                                </form>
                            @else
                                <span class="muted">Sudah ditinjau</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="6">
                        <strong>Belum ada pengajuan.</strong>
                        <span>Mulai dengan mengajukan cuti, izin sakit, atau dinas luar.</span>
                        <a href="{{ route('dosen.leaves.create') }}">Buat pengajuan izin</a>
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
