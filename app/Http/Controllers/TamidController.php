<?php

namespace App\Http\Controllers;

use App\Models\Tamid;
use App\Models\Lanah;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TamidController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            $query = Tamid::with('lanah')->whereIn('lanah_id', $lanahIds);
            $lanahs = $coach ? $coach->lanahs()->where('status', 'aktif')->get() : collect();
        } else {
            $query = Tamid::with('lanah');
            $lanahs = Lanah::where('status', 'aktif')->get();
        }
        
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nis_internal', 'like', "%{$search}%");
            });
        }

        if ($request->has('lanah_id') && $request->input('lanah_id') != '') {
            $query->where('lanah_id', $request->input('lanah_id'));
        }

        $tamids = $query->paginate(10)->withQueryString();
        return view('tamids.index', compact('tamids', 'lanahs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahs = $coach ? $coach->lanahs()->where('status', 'aktif')->get() : collect();
        } else {
            $lanahs = Lanah::where('status', 'aktif')->get();
        }
        return view('tamids.create', compact('lanahs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            if (!in_array($request->input('lanah_id'), $lanahIds)) {
                abort(403, 'Anda tidak memiliki akses ke Lanah ini.');
            }
        }

        $validated = $request->validate([
            'nis_internal' => 'required|unique:tamids',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'nama_orang_tua' => 'required|string|max:255',
            'nomor_hp_orang_tua' => 'required|string|regex:/^[0-9]+$/|max:20',
            'alamat' => 'required|string',
            'lanah_id' => 'required|exists:lanahs,id',
            'status' => 'required|in:aktif,nonaktif,alumni',
        ], [
            'nomor_hp_orang_tua.regex' => 'Nomor HP Orang Tua hanya boleh berisi angka (0-9).'
        ]);

        $validated['nama_ayah'] = $validated['nama_orang_tua'];
        $validated['nama_ibu'] = $validated['nama_orang_tua'];

        Tamid::create($validated);

        return redirect()->route('tamids.index', $request->query())->with('success', 'Data Tamid berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tamid $tamid)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            if (!in_array($tamid->lanah_id, $lanahIds)) {
                abort(403, 'Anda tidak memiliki akses ke data Tamid ini.');
            }
        }
        return view('tamids.show', compact('tamid'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tamid $tamid)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            if (!in_array($tamid->lanah_id, $lanahIds)) {
                abort(403, 'Anda tidak memiliki akses ke data Tamid ini.');
            }
            $lanahs = $coach ? $coach->lanahs()->where('status', 'aktif')->get() : collect();
        } else {
            $lanahs = Lanah::where('status', 'aktif')->get();
        }
        return view('tamids.edit', compact('tamid', 'lanahs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tamid $tamid)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            if (!in_array($tamid->lanah_id, $lanahIds) || !in_array($request->input('lanah_id'), $lanahIds)) {
                abort(403, 'Anda tidak memiliki akses ke data Tamid atau Lanah ini.');
            }
        }

        $validated = $request->validate([
            'nis_internal' => 'required|unique:tamids,nis_internal,' . $tamid->id,
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'nama_orang_tua' => 'required|string|max:255',
            'nomor_hp_orang_tua' => 'required|string|regex:/^[0-9]+$/|max:20',
            'alamat' => 'required|string',
            'lanah_id' => 'required|exists:lanahs,id',
            'status' => 'required|in:aktif,nonaktif,alumni',
        ], [
            'nomor_hp_orang_tua.regex' => 'Nomor HP Orang Tua hanya boleh berisi angka (0-9).'
        ]);

        $validated['nama_ayah'] = $validated['nama_orang_tua'];
        $validated['nama_ibu'] = $validated['nama_orang_tua'];

        $tamid->update($validated);

        return redirect()->route('tamids.index', $request->query())->with('success', 'Data Tamid berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Tamid $tamid)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            if (!in_array($tamid->lanah_id, $lanahIds)) {
                abort(403, 'Anda tidak memiliki akses ke data Tamid ini.');
            }
        }
        $tamid->delete();
        return redirect()->route('tamids.index', $request->query())->with('success', 'Data Tamid berhasil dihapus.');
    }

    /**
     * Remove multiple specified resources from storage.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:tamids,id',
        ]);

        $ids = $validated['ids'];

        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            $tamids = Tamid::whereIn('id', $ids)->whereIn('lanah_id', $lanahIds)->get();
        } else {
            $tamids = Tamid::whereIn('id', $ids)->get();
        }

        $count = $tamids->count();
        if ($count > 0) {
            foreach ($tamids as $tamid) {
                $tamid->delete();
            }
            return redirect()->route('tamids.index', $request->query())->with('success', "{$count} Data Tamid berhasil dihapus.");
        }

        return redirect()->route('tamids.index', $request->query())->with('error', 'Tidak ada data Tamid yang dapat dihapus.');
    }

    /**
     * Download template Excel for importing Tamids.
     */
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Import Tamid');

        // Title / Instructions
        $sheet->setCellValue('A1', 'TEMPLATE IMPORT DATA TAMID');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        // Headers
        $headers = [
            'A3' => 'Niath*',
            'B3' => 'Nama Lengkap*',
            'C3' => 'Jenis Kelamin (L/P)*',
            'D3' => 'Tempat Lahir*',
            'E3' => 'Tanggal Lahir (YYYY-MM-DD)*',
            'F3' => 'Nama Orang Tua*',
            'G3' => 'No. HP Orang Tua*',
            'H3' => 'Alamat*',
            'I3' => 'Lanah (Nama Lanah atau ID)*',
            'J3' => 'Status (aktif/nonaktif/alumni)',
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        // Header Styling
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0B6B1F'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        $sheet->getStyle('A3:J3')->applyFromArray($headerStyle);

        // Sample data rows
        if (auth()->check() && auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $sampleLanah = $coach ? $coach->lanahs()->where('status', 'aktif')->first() : null;
        } else {
            $sampleLanah = Lanah::where('status', 'aktif')->first();
        }
        $lanahName = $sampleLanah ? $sampleLanah->nama_lanah : 'Lanah Utama';

        $sampleData = [
            [
                'TMD-0001',
                'Ahmad Fauzi',
                'L',
                'Jakarta',
                '2010-05-15',
                'Budi Santoso',
                '081234567890',
                'Jl. Mawar No. 12, Jakarta',
                $lanahName,
                'aktif'
            ],
            [
                'TMD-0002',
                'Ahmad Atar',
                'L',
                'Bandung',
                '2011-08-20',
                'Rahman',
                '089876543210',
                'Jl. Melati No. 5, Bandung',
                $lanahName,
                'aktif'
            ]
        ];

        $row = 4;
        foreach ($sampleData as $data) {
            $col = 'A';
            foreach ($data as $val) {
                $sheet->setCellValue($col . $row, $val);
                $col++;
            }
            $row++;
        }

        // Auto-fit column widths
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'template_import_tamid.xlsx';

        $response = new StreamedResponse(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        });

        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment;filename="' . $filename . '"');
        $response->headers->set('Cache-Control', 'max-age=0');

        return $response;
    }

    /**
     * Import Tamid data from uploaded Excel file.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'Silakan pilih file Excel yang ingin diunggah.',
            'file.mimes' => 'Format file harus berupa .xlsx, .xls, atau .csv.',
            'file.max' => 'Ukuran file tidak boleh lebih dari 5MB.',
        ]);

        try {
            $file = $request->file('file');
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);

            // Fetch valid lanahs map (lowercase name => id, and string id => id)
            if (auth()->user()->role === 'pelatih') {
                $coach = auth()->user()->coach;
                $lanahs = $coach ? $coach->lanahs()->get() : collect();
            } else {
                $lanahs = Lanah::all();
            }

            $lanahMap = [];
            foreach ($lanahs as $l) {
                $lanahMap[(string)$l->id] = $l->id;
                $lanahMap[mb_strtolower(trim($l->nama_lanah))] = $l->id;
            }

            $importedCount = 0;
            $errors = [];
            $headerRowIndex = 0;

            foreach ($rows as $rowIndex => $row) {
                $colA = trim((string)($row['A'] ?? ''));
                $colB = trim((string)($row['B'] ?? ''));

                if (str_contains(strtolower($colA), 'niath') || str_contains(strtolower($colA), 'nis') || str_contains(strtolower($colB), 'nama lengkap')) {
                    $headerRowIndex = $rowIndex;
                    continue;
                }

                if ($headerRowIndex > 0 && $rowIndex <= $headerRowIndex) {
                    continue;
                }

                if ($rowIndex <= 3 && (str_contains(strtolower($colA), 'template') || str_contains(strtolower($colA), 'niath'))) {
                    continue;
                }

                // Skip completely empty rows
                $hasData = false;
                foreach ($row as $cell) {
                    if (trim((string)$cell) !== '') {
                        $hasData = true;
                        break;
                    }
                }
                if (!$hasData) {
                    continue;
                }

                $nisInternal = trim((string)($row['A'] ?? ''));
                $namaLengkap = trim((string)($row['B'] ?? ''));
                $genderRaw = trim((string)($row['C'] ?? ''));
                $tempatLahir = trim((string)($row['D'] ?? ''));
                $tanggalLahirRaw = $row['E'] ?? '';
                $namaOrangTua = trim((string)($row['F'] ?? ''));
                $hpOrangTua = trim((string)($row['G'] ?? ''));
                $alamat = trim((string)($row['H'] ?? ''));
                $lanahInput = trim((string)($row['I'] ?? ''));
                $statusRaw = trim((string)($row['J'] ?? ''));

                $rowLabel = "Baris #{$rowIndex}";

                if ($nisInternal === '' || $namaLengkap === '') {
                    $errors[] = "{$rowLabel}: Niath dan Nama Lengkap wajib diisi.";
                    continue;
                }

                if (Tamid::where('nis_internal', $nisInternal)->exists()) {
                    $errors[] = "{$rowLabel}: NIATH '{$nisInternal}' sudah terdaftar dalam sistem.";
                    continue;
                }

                $genderFirst = strtoupper(substr($genderRaw, 0, 1));
                $jenisKelamin = ($genderFirst === 'P') ? 'P' : 'L';

                $tanggalLahir = null;
                if (is_numeric($tanggalLahirRaw)) {
                    try {
                        $dt = ExcelDate::excelToDateTimeObject($tanggalLahirRaw);
                        $tanggalLahir = $dt->format('Y-m-d');
                    } catch (\Exception $e) {
                        $tanggalLahir = null;
                    }
                } else {
                    $time = strtotime((string)$tanggalLahirRaw);
                    if ($time !== false) {
                        $tanggalLahir = date('Y-m-d', $time);
                    }
                }

                if (!$tanggalLahir) {
                    $errors[] = "{$rowLabel}: Format tanggal lahir tidak valid (gunakan format YYYY-MM-DD).";
                    continue;
                }

                $lanahId = null;
                $lanahKey = mb_strtolower($lanahInput);
                if (isset($lanahMap[$lanahInput])) {
                    $lanahId = $lanahMap[$lanahInput];
                } elseif (isset($lanahMap[$lanahKey])) {
                    $lanahId = $lanahMap[$lanahKey];
                } else {
                    $errors[] = "{$rowLabel}: Lanah '{$lanahInput}' tidak ditemukan atau Anda tidak memiliki akses.";
                    continue;
                }

                $hpCleaned = preg_replace('/[^0-9]/', '', $hpOrangTua);
                if ($hpCleaned === '') {
                    $hpCleaned = '08000000000';
                }

                $statusLower = strtolower($statusRaw);
                $status = in_array($statusLower, ['aktif', 'nonaktif', 'alumni']) ? $statusLower : 'aktif';

                Tamid::create([
                    'nis_internal' => $nisInternal,
                    'nama_lengkap' => $namaLengkap,
                    'jenis_kelamin' => $jenisKelamin,
                    'tempat_lahir' => $tempatLahir ?: '-',
                    'tanggal_lahir' => $tanggalLahir,
                    'nama_orang_tua' => $namaOrangTua ?: '-',
                    'nama_ayah' => $namaOrangTua ?: '-',
                    'nama_ibu' => $namaOrangTua ?: '-',
                    'nomor_hp_orang_tua' => $hpCleaned,
                    'alamat' => $alamat ?: '-',
                    'lanah_id' => $lanahId,
                    'status' => $status,
                ]);

                $importedCount++;
            }

            if ($importedCount > 0 && count($errors) === 0) {
                return redirect()->route('tamids.index', $request->query())
                    ->with('success', "Berhasil mengimpor {$importedCount} data Tamid.");
            } elseif ($importedCount > 0 && count($errors) > 0) {
                return redirect()->route('tamids.index', $request->query())
                    ->with('success', "Berhasil mengimpor {$importedCount} data Tamid.")
                    ->with('import_errors', $errors);
            } else {
                return redirect()->route('tamids.index', $request->query())
                    ->with('error', 'Gagal mengimpor data Tamid.')
                    ->with('import_errors', $errors);
            }

        } catch (\Exception $e) {
            return redirect()->route('tamids.index', $request->query())
                ->with('error', 'Terjadi kesalahan saat membaca file Excel: ' . $e->getMessage());
        }
    }
}
