@extends('layouts.app')

@section('title', 'Ubah Pengajuan')

@section('content')
<header class="page-head">
    <div>
        <h1>Ubah pengajuan izin</h1>
        <p class="page-meta">
            <span class="mono">IZN-{{ str_pad($leave->id, 3, '0', STR_PAD_LEFT) }}</span>
            <span>{{ $leave->category->name }} · {{ $leave->start_date->format('d M') }}–{{ $leave->end_date->format('d M Y') }}</span>
        </p>
    </div>
    <div class="page-actions">
        <x-status :value="$leave->status" />
    </div>
</header>

<form class="sheet" method="post" action="{{ route('dosen.leaves.update', $leave) }}" enctype="multipart/form-data">
    @csrf
    @method('put')
    @include('dosen.leaves._form', ['leave' => $leave])
    <div class="form-actions">
        <button class="btn btn--primary" type="submit">Simpan perubahan</button>
        <a class="btn" href="{{ route('dosen.leaves.index') }}">Batal</a>
    </div>
</form>
@endsection
