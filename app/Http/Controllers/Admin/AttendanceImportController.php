<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttendanceImportController extends Controller
{
    public function index(): View
    {
        return view('admin.attendances.index', [
            'attendanceLogs' => AttendanceLog::with('user')->latest('attendance_date')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.attendances.import');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'file', 'mimes:csv,txt', 'max:10240']]);
        $file = fopen($request->file('file')->getRealPath(), 'r');
        if ($file === false) {
            throw ValidationException::withMessages(['file' => 'File CSV tidak dapat dibaca.']);
        }

        $headers = fgetcsv($file, null, ',', '"', '');
        if ($headers === false) {
            fclose($file);
            throw ValidationException::withMessages(['file' => 'File CSV kosong.']);
        }
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headers[0]);
        $headers = array_map(fn ($header) => strtolower(trim((string) $header)), $headers);
        $required = ['employee_number', 'attendance_date', 'check_in', 'check_out', 'status'];
        if (array_diff($required, $headers)) {
            fclose($file);
            throw ValidationException::withMessages([
                'file' => 'Kolom CSV wajib: '.implode(', ', $required).'.',
            ]);
        }

        $imported = 0;
        $line = 1;
        try {
            DB::transaction(function () use ($file, $headers, &$imported, &$line): void {
                while (($row = fgetcsv($file, null, ',', '"', '')) !== false) {
                    $line++;
                    if ($row === [null] || count(array_filter($row, fn ($value) => $value !== null && trim($value) !== '')) === 0) {
                        continue;
                    }
                    if (count($row) !== count($headers)) {
                        throw ValidationException::withMessages(['file' => "Jumlah kolom tidak sesuai pada baris {$line}."]);
                    }

                    $record = array_combine($headers, array_map(fn ($value) => trim((string) $value), $row));
                    $record['check_in'] = $record['check_in'] === '' ? null : $record['check_in'];
                    $record['check_out'] = $record['check_out'] === '' ? null : $record['check_out'];
                    $validator = Validator::make($record, [
                        'employee_number' => ['required', 'string'],
                        'attendance_date' => ['required', 'date_format:Y-m-d'],
                        'check_in' => ['nullable', 'date_format:H:i:s'],
                        'check_out' => ['nullable', 'date_format:H:i:s'],
                        'status' => ['required', 'in:hadir,terlambat,izin,sakit,alpa'],
                    ]);
                    if ($validator->fails()) {
                        throw ValidationException::withMessages(['file' => "Data tidak valid pada baris {$line}: ".$validator->errors()->first()]);
                    }

                    $user = User::where('employee_number', $record['employee_number'])->first();
                    if (! $user) {
                        throw ValidationException::withMessages(['file' => "Nomor pegawai tidak ditemukan pada baris {$line}."]);
                    }

                    AttendanceLog::updateOrCreate(
                        ['user_id' => $user->id, 'attendance_date' => $record['attendance_date']],
                        [
                            'check_in' => $record['check_in'] ?: null,
                            'check_out' => $record['check_out'] ?: null,
                            'source' => 'fingerprint',
                            'status' => $record['status'],
                        ],
                    );
                    $imported++;
                }
            });
        } finally {
            fclose($file);
        }

        return redirect()->route('admin.attendances.index')
            ->with('success', "{$imported} baris presensi berhasil diimpor.");
    }
}
