@extends('layouts.app')

@section('title', 'Master Pegawai')

@section('content')
<h1>Master pegawai</h1>
<p><a href="{{ route('admin.employees.create') }}">Tambah pegawai</a></p>
<table><thead><tr><th>Nama</th><th>Email</th><th>NIP/Nomor</th><th>Peran</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($employees as $employee)
    <tr>
        <td>{{ $employee->name }}</td><td>{{ $employee->email }}</td><td>{{ $employee->employee_number }}</td>
        <td>{{ $employee->role }}</td><td>{{ $employee->is_active ? 'Aktif' : 'Nonaktif' }}</td>
        <td class="actions"><a href="{{ route('admin.employees.edit', $employee) }}">Ubah</a>
            @if($employee->is_active)<form method="post" action="{{ route('admin.employees.destroy', $employee) }}" onsubmit="return confirm('Nonaktifkan pegawai ini?')">@csrf @method('delete')<button>Nonaktifkan</button></form>@endif
        </td>
    </tr>
@empty
    <tr><td colspan="6">Belum ada data pegawai.</td></tr>
@endforelse
</tbody></table>
{{ $employees->links() }}
@endsection
