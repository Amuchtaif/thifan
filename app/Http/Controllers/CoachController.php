<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use Illuminate\Http\Request;
use App\Services\NiathService;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CoachController extends Controller
{
    /**
     * AJAX endpoint to generate a NIATH code.
     */
    public function generateNiath(Request $request)
    {
        $validated = $request->validate([
            'jenis_anggota' => 'required|string',
            'kode_prov' => 'required|string|size:2',
            'tanggal_lahir' => 'required|string',
            'tahun_masuk' => 'required|string',
        ]);

        try {
            $niath = NiathService::generate(
                $validated['jenis_anggota'],
                $validated['kode_prov'],
                $validated['tanggal_lahir'],
                $validated['tahun_masuk']
            );

            return response()->json([
                'success' => true,
                'niath' => $niath
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->check() && auth()->user()->role === 'pelatih') {
                abort(403, 'Aksi ini dilarang untuk role Pelatih.');
            }
            return $next($request);
        });
    }

    /**
     * Export coaches data to Excel.
     */
    public function export(Request $request)
    {
        $query = Coach::query();

        if ($request->has('search') && !empty($request->input('search'))) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('kode_pelatih', 'like', "%{$search}%")
                  ->orWhere('domisili', 'like', "%{$search}%");
            });
        }

        $coaches = $query->orderBy('nama_lengkap', 'asc')->get();

        $zipStreamPath = base_path('vendor/maennchen/zipstream-php/src/ZipStream.php');
        $hasZipStream = file_exists($zipStreamPath) || class_exists(\ZipStream\ZipStream::class);

        if ($hasZipStream) {
            try {
                $spreadsheet = new Spreadsheet();
                $sheet = $spreadsheet->getActiveSheet();
                $sheet->setTitle('Data Pelatih');

                // Title Row
                $sheet->mergeCells('A1:L1');
                $sheet->setCellValue('A1', 'DATA MASTER PELATIH THIFAN');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Header Row
                $headers = [
                    'A3' => 'NO',
                    'B3' => 'NIATH',
                    'C3' => 'NAMA LENGKAP',
                    'D3' => 'TEMPAT LAHIR',
                    'E3' => 'TANGGAL LAHIR',
                    'F3' => 'NO. HP',
                    'G3' => 'EMAIL',
                    'H3' => 'ALAMAT',
                    'I3' => 'DOMISILI',
                    'J3' => 'PENDIDIKAN TERAKHIR',
                    'K3' => 'TINGKATAN',
                    'L3' => 'STATUS',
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
                        'startColor' => ['rgb' => '1F4E78'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D9D9D9'],
                        ],
                    ],
                ];

                $sheet->getStyle('A3:L3')->applyFromArray($headerStyle);
                $sheet->getRowDimension(3)->setRowHeight(25);

                // Data Rows
                $row = 4;
                foreach ($coaches as $index => $coach) {
                    $sheet->setCellValue('A' . $row, $index + 1);
                    $sheet->setCellValueExplicit('B' . $row, $coach->kode_pelatih ?? '-', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                    $sheet->setCellValue('C' . $row, $coach->nama_lengkap ?? '-');
                    $sheet->setCellValue('D' . $row, $coach->tempat_lahir ?? '-');
                    $sheet->setCellValue('E' . $row, $coach->tanggal_lahir ? date('d/m/Y', strtotime($coach->tanggal_lahir)) : '-');
                    $sheet->setCellValueExplicit('F' . $row, $coach->nomor_hp ?? '-', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                    $sheet->setCellValue('G' . $row, $coach->email ?? '-');
                    $sheet->setCellValue('H' . $row, $coach->alamat ?? '-');
                    $sheet->setCellValue('I' . $row, $coach->domisili ?? '-');
                    $sheet->setCellValue('J' . $row, $coach->pendidikan_terakhir ?? '-');
                    $sheet->setCellValue('K' . $row, $coach->tingkatan ?? '-');
                    $sheet->setCellValue('L' . $row, ucfirst($coach->status ?? '-'));

                    // Alignments
                    $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('L' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    // Row Borders
                    $sheet->getStyle('A' . $row . ':L' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('E0E0E0');

                    $row++;
                }

                // Auto size columns
                foreach (range('A', 'L') as $columnID) {
                    $sheet->getColumnDimension($columnID)->setAutoSize(true);
                }

                $fileName = 'data-pelatih-' . date('Y-m-d') . '.xlsx';
                $tempFile = tempnam(sys_get_temp_dir(), 'coaches_export_');

                $writer = new Xlsx($spreadsheet);
                $writer->save($tempFile);

                return response()->download($tempFile, $fileName, [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'Cache-Control' => 'max-age=0, must-revalidate',
                    'Pragma' => 'public',
                ])->deleteFileAfterSend(true);
            } catch (\Throwable $e) {
                // Fallback to CSV if ZipStream or XLSX fails
            }
        }

        // CSV Fallback
        $fileName = 'data-pelatih-' . date('Y-m-d') . '.csv';
        $tempFile = tempnam(sys_get_temp_dir(), 'coaches_export_');
        $handle = fopen($tempFile, 'w');

        // Add UTF-8 BOM for Microsoft Excel compatibility
        fputs($handle, "\xEF\xBB\xBF");

        fputcsv($handle, ['NO', 'NIATH', 'NAMA LENGKAP', 'TEMPAT LAHIR', 'TANGGAL LAHIR', 'NO. HP', 'EMAIL', 'ALAMAT', 'DOMISILI', 'PENDIDIKAN TERAKHIR', 'TINGKATAN', 'STATUS']);

        foreach ($coaches as $index => $coach) {
            fputcsv($handle, [
                $index + 1,
                $coach->kode_pelatih ?? '-',
                $coach->nama_lengkap ?? '-',
                $coach->tempat_lahir ?? '-',
                $coach->tanggal_lahir ? date('d/m/Y', strtotime($coach->tanggal_lahir)) : '-',
                $coach->nomor_hp ?? '-',
                $coach->email ?? '-',
                $coach->alamat ?? '-',
                $coach->domisili ?? '-',
                $coach->pendidikan_terakhir ?? '-',
                $coach->tingkatan ?? '-',
                ucfirst($coach->status ?? '-'),
            ]);
        }
        fclose($handle);

        return response()->download($tempFile, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'max-age=0, must-revalidate',
            'Pragma' => 'public',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Coach::query();
        
        if ($request->has('search') && !empty($request->input('search'))) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('kode_pelatih', 'like', "%{$search}%")
                  ->orWhere('domisili', 'like', "%{$search}%");
            });
        }

        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $coaches = $query->paginate($perPage)->withQueryString();
        return view('coaches.index', compact('coaches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('coaches.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_pelatih' => 'required|unique:coaches',
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'nullable|string|max:20',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'nomor_hp' => 'required|string|regex:/^[0-9]+$/|max:20',
            'email' => 'required|email|unique:coaches|unique:users,email',
            'alamat' => 'required|string',
            'domisili' => 'required|string|max:255',
            'pendidikan_terakhir' => 'required|string|max:255',
            'tingkatan' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nomor_hp.regex' => 'Nomor HP hanya boleh berisi angka (0-9).'
        ]);

        $user = \App\Models\User::create([
            'name' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'pelatih'
        ]);

        $validated['user_id'] = $user->id;
        Coach::create($validated);

        return redirect()->route('coaches.index', $request->query())->with('success', 'Data Pelatih berhasil ditambahkan (Password login default: password).');
    }

    /**
     * Display the specified resource.
     */
    public function show(Coach $coach)
    {
        return view('coaches.show', compact('coach'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coach $coach)
    {
        return view('coaches.edit', compact('coach'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Coach $coach)
    {
        $validated = $request->validate([
            'kode_pelatih' => 'required|unique:coaches,kode_pelatih,' . $coach->id,
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'nullable|string|max:20',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'nomor_hp' => 'required|string|regex:/^[0-9]+$/|max:20',
            'email' => 'required|email|unique:coaches,email,' . $coach->id,
            'alamat' => 'required|string',
            'domisili' => 'required|string|max:255',
            'pendidikan_terakhir' => 'required|string|max:255',
            'tingkatan' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nomor_hp.regex' => 'Nomor HP hanya boleh berisi angka (0-9).'
        ]);

        $coach->update($validated);

        // Update user email/name if user relationship exists
        if ($coach->user) {
            $coach->user->update([
                'name' => $coach->nama_lengkap,
                'email' => $coach->email,
            ]);
        }

        return redirect()->route('coaches.index', $request->query())->with('success', 'Data Pelatih berhasil diperbarui.');
    }

    /**
     * Reset coach user password to default 'password'.
     */
    public function resetPassword(Request $request, Coach $coach)
    {
        $user = $coach->user;

        if (!$user) {
            $user = \App\Models\User::create([
                'name' => $coach->nama_lengkap,
                'email' => $coach->email,
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'pelatih'
            ]);
            $coach->update(['user_id' => $user->id]);
        } else {
            $user->update([
                'password' => \Illuminate\Support\Facades\Hash::make('password')
            ]);
        }

        return redirect()->route('coaches.index', $request->query())->with('success', 'Password pelatih ' . $coach->nama_lengkap . ' berhasil di-reset menjadi: password');
    }

    /**
     * Toggle coach active/inactive status.
     */
    public function toggleStatus(Request $request, Coach $coach)
    {
        $newStatus = $coach->status === 'aktif' ? 'nonaktif' : 'aktif';
        $coach->update(['status' => $newStatus]);

        $statusText = $newStatus === 'aktif' ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('coaches.index', $request->query())->with('success', 'Status pelatih ' . $coach->nama_lengkap . ' berhasil ' . $statusText . '.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Coach $coach)
    {
        DB::transaction(function () use ($coach) {
            $user = $coach->user;

            // Get all lanahs associated with this coach
            $lanahs = $coach->lanahs;

            foreach ($lanahs as $lanah) {
                // Delete all tamids in this lanah
                $lanah->tamids()->delete();
                
                // Detach from other coaches (if any) and delete the lanah
                $lanah->coaches()->detach();
                $lanah->delete();
            }

            // Detach any remaining lanah relationships for the coach
            $coach->lanahs()->detach();

            // Delete the coach first
            $coach->delete();

            // Delete the user (if any)
            if ($user) {
                $user->delete();
            }
        });

        return redirect()->route('coaches.index', $request->query())->with('success', 'Data Pelatih beserta seluruh data terkait (SK, Lanah, Tamid, Akun User) berhasil dihapus.');
    }
}
