<?php

declare(strict_types=1);

class PihpsImportService
{
    /** @var array<string, string[]> Alias nama komoditas PIHPS -> nama baku tb_komoditas */
    private const ALIASES = [
        'Beras Super I' => [
            'beras super i',
            'beras kualitas super i',
            'beras kualitas super 1',
            'beras super 1',
        ],
        'Gula Pasir Lokal' => [
            'gula pasir lokal',
        ],
        'Minyak Goreng Kemasan Bermerk I' => [
            'minyak goreng kemasan bermerk i',
            'minyak goreng kemasan bermerk 1',
            'minyak goreng kemasan bermerek i',
            'minyak goreng kemasan bermerek 1',
        ],
        'Telur Ayam Ras Segar' => [
            'telur ayam ras segar',
        ],
        'Bawang Merah Sedang' => [
            'bawang merah sedang',
            'bawang merah ukuran sedang',
        ],
    ];

    /**
     * Parse file upload (.xlsx atau .csv) menjadi daftar baris bulanan siap pratinjau.
     *
     * @return array{
     *     format: string,
     *     aggregation: string,
     *     source_name: string,
     *     items: array<int, array<string, mixed>>,
     *     unmatched_commodities: array<int, string>,
     *     warnings: array<int, string>,
     *     counts: array{baru: int, timpa: int, total: int}
     * }
     */
    public function parseUpload(array $file, string $aggregation = 'mean', string $sumberData = 'PIHPS Nasional'): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Pilih file .xlsx atau .csv yang valid terlebih dahulu.');
        }

        $origName = (string) ($file['name'] ?? 'import');
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        if (!in_array($ext, ['csv', 'xlsx'], true)) {
            throw new RuntimeException('Format file harus .xlsx (ekspor asli PIHPS) atau .csv.');
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > 5 * 1024 * 1024) {
            throw new RuntimeException('Ukuran file harus antara 1 byte sampai 5 MB.');
        }

        $agg = in_array($aggregation, ['mean', 'last'], true) ? $aggregation : 'mean';
        $tmpPath = (string) $file['tmp_name'];

        $grid = ($ext === 'xlsx') ? $this->readXlsxGrid($tmpPath) : $this->readCsvGrid($tmpPath);
        if (count($grid) < 2) {
            throw new RuntimeException('File tidak memiliki cukup baris data untuk diimpor.');
        }

        $commodityLookup = $this->buildCommodityLookup();
        $headerInfo = $this->detectHorizontalPihpsHeader($grid);

        if ($headerInfo !== null) {
            $parsed = $this->extractHorizontalPihps($grid, $headerInfo, $commodityLookup, $agg, $sumberData);
            $format = 'PIHPS Horizontal (komoditas per baris, tanggal per kolom)';
        } else {
            $parsed = $this->extractVerticalStandard($grid, $commodityLookup, $sumberData);
            $format = 'Standar Vertikal (komoditas, periode, harga, sumber_data)';
        }

        // Bandingkan terhadap database untuk status baru/timpa
        $priceModel = new CommodityPrice();
        $baru = 0;
        $timpa = 0;
        foreach ($parsed['items'] as &$item) {
            $exists = $priceModel->existsByCommodityAndPeriode((int) $item['id_komoditas'], (string) $item['periode']);
            $item['status'] = $exists ? 'timpa' : 'baru';
            if ($exists) {
                $timpa++;
            } else {
                $baru++;
            }
        }
        unset($item);

        // Urutkan berdasarkan periode lalu ID komoditas
        usort($parsed['items'], static function (array $a, array $b): int {
            $c = strcmp((string) $a['periode'], (string) $b['periode']);
            return $c !== 0 ? $c : ((int) $a['id_komoditas'] <=> (int) $b['id_komoditas']);
        });

        return [
            'format' => $format,
            'aggregation' => $agg,
            'source_name' => $origName,
            'items' => $parsed['items'],
            'unmatched_commodities' => $parsed['unmatched'],
            'warnings' => $parsed['warnings'],
            'counts' => [
                'baru' => $baru,
                'timpa' => $timpa,
                'total' => count($parsed['items']),
            ],
        ];
    }

    private function readXlsxGrid(string $tmpPath): array
    {
        $raw = file_get_contents($tmpPath);
        if ($raw === false) {
            throw new RuntimeException('Gagal membaca file XLSX yang diunggah.');
        }

        $py = new PythonService();
        $res = $py->parseXlsx(base64_encode($raw));
        return $res['data']['rows'] ?? [];
    }

    private function readCsvGrid(string $tmpPath): array
    {
        $content = file_get_contents($tmpPath);
        if ($content === false) {
            throw new RuntimeException('Gagal membaca file CSV.');
        }

        // Hapus UTF-8 BOM jika ada
        $content = (string) preg_replace('/^\xEF\xBB\xBF/', '', $content);
        $firstLine = strtok($content, "\r\n") ?: '';

        $counts = [
            ';' => substr_count($firstLine, ';'),
            "\t" => substr_count($firstLine, "\t"),
            ',' => substr_count($firstLine, ','),
        ];
        arsort($counts);
        $delimiter = array_key_first($counts) ?: ',';

        $rows = [];
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $content);
        rewind($stream);
        while (($row = fgetcsv($stream, 0, $delimiter)) !== false) {
            $cleaned = array_map(static fn ($v) => trim((string) $v), $row);
            if (implode('', $cleaned) !== '') {
                $rows[] = $cleaned;
            }
        }
        fclose($stream);
        return $rows;
    }

    /**
     * @return array<string, array{id: int, nama: string, satuan: string}>
     */
    private function buildCommodityLookup(): array
    {
        $commodities = (new Commodity())->allWithStats();
        $lookup = [];
        foreach ($commodities as $c) {
            $meta = [
                'id' => (int) $c['id_komoditas'],
                'nama' => (string) $c['nama_komoditas'],
                'satuan' => (string) $c['satuan'],
            ];
            $norm = $this->normalizeName((string) $c['nama_komoditas']);
            $lookup[$norm] = $meta;
            $lookup[(string) $c['id_komoditas']] = $meta;

            if (isset(self::ALIASES[$c['nama_komoditas']])) {
                foreach (self::ALIASES[$c['nama_komoditas']] as $alias) {
                    $lookup[$this->normalizeName($alias)] = $meta;
                }
            }
        }
        return $lookup;
    }

    private function normalizeName(string $name): string
    {
        $clean = strtolower(trim($name));
        $clean = (string) preg_replace('/\s+/', ' ', $clean);
        return $clean;
    }

    /**
     * Deteksi baris header PIHPS (mis. "No | Komoditas (Rp) | 15/ 12/ 2026 | 16/ 12/ 2026 ...").
     *
     * @return array{header_row: int, name_col: int, date_cols: array<int, string>}|null
     */
    private function detectHorizontalPihpsHeader(array $grid): ?array
    {
        $scanLimit = min(10, count($grid));
        for ($r = 0; $r < $scanLimit; $r++) {
            $row = $grid[$r];
            $dateCols = [];
            $nameCol = -1;

            foreach ($row as $idx => $cell) {
                $cellLow = $this->normalizeName((string) $cell);
                if ($nameCol === -1 && str_contains($cellLow, 'komoditas')) {
                    $nameCol = $idx;
                    continue;
                }
                $parsedDate = $this->parseDateHeader((string) $cell);
                if ($parsedDate !== null) {
                    $dateCols[$idx] = $parsedDate;
                }
            }

            if ($nameCol !== -1 && count($dateCols) >= 1) {
                return [
                    'header_row' => $r,
                    'name_col' => $nameCol,
                    'date_cols' => $dateCols,
                ];
            }
        }
        return null;
    }

    /**
     * Parse tanggal kolom PIHPS menjadi 'YYYY-MM-DD'.
     */
    private function parseDateHeader(string $raw): ?string
    {
        $s = trim($raw);
        if ($s === '') {
            return null;
        }

        // Hapus spasi di sekitar "/" atau "-" (contoh: "15/ 12/ 2026" -> "15/12/2026")
        $compact = (string) preg_replace('/\s*([\/\-])\s*/', '$1', $s);

        // DD/MM/YYYY atau DD-MM-YYYY
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $compact, $m)) {
            $d = (int) $m[1];
            $mo = (int) $m[2];
            $y = (int) $m[3];
            if (checkdate($mo, $d, $y)) {
                return sprintf('%04d-%02d-%02d', $y, $mo, $d);
            }
        }

        // YYYY-MM-DD atau YYYY/MM/DD
        if (preg_match('/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})$/', $compact, $m)) {
            $y = (int) $m[1];
            $mo = (int) $m[2];
            $d = (int) $m[3];
            if (checkdate($mo, $d, $y)) {
                return sprintf('%04d-%02d-%02d', $y, $mo, $d);
            }
        }

        // YYYY-MM atau MM/YYYY
        if (preg_match('/^(\d{4})[\/\-](\d{1,2})$/', $compact, $m)) {
            $y = (int) $m[1];
            $mo = (int) $m[2];
            if (checkdate($mo, 1, $y)) {
                return sprintf('%04d-%02d-01', $y, $mo);
            }
        }
        if (preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $compact, $m)) {
            $mo = (int) $m[1];
            $y = (int) $m[2];
            if (checkdate($mo, 1, $y)) {
                return sprintf('%04d-%02d-01', $y, $mo);
            }
        }

        // Nama bulan Indonesia/Inggris: "Januari 2020", "Jan 2020", "Des 2026"
        $monthMap = [
            'jan' => 1, 'januari' => 1, 'january' => 1,
            'feb' => 2, 'februari' => 2, 'february' => 2,
            'mar' => 3, 'maret' => 3, 'march' => 3,
            'apr' => 4, 'april' => 4,
            'mei' => 5, 'may' => 5,
            'jun' => 6, 'juni' => 6, 'june' => 6,
            'jul' => 7, 'juli' => 7, 'july' => 7,
            'agu' => 8, 'ags' => 8, 'agustus' => 8, 'aug' => 8, 'august' => 8,
            'sep' => 9, 'sept' => 9, 'september' => 9,
            'okt' => 10, 'oktober' => 10, 'oct' => 10, 'october' => 10,
            'nov' => 11, 'november' => 11,
            'des' => 12, 'desember' => 12, 'dec' => 12, 'december' => 12,
        ];
        if (preg_match('/^([A-Za-z]+)\s+(\d{4})$/', $s, $m)) {
            $mk = strtolower($m[1]);
            $y = (int) $m[2];
            if (isset($monthMap[$mk]) && $y >= 2000 && $y <= 2100) {
                return sprintf('%04d-%02d-01', $y, $monthMap[$mk]);
            }
        }

        // Excel serial date (angka 5 digit antara 40000 - 60000)
        if (preg_match('/^\d{5}(\.\d+)?$/', $s)) {
            $serial = (int) floor((float) $s);
            if ($serial >= 40000 && $serial <= 60000) {
                $ts = ($serial - 25569) * 86400;
                return gmdate('Y-m-d', $ts);
            }
        }

        return null;
    }

    private function parsePriceNumber(string $raw): ?float
    {
        $s = trim($raw);
        if ($s === '' || $s === '-' || strtolower($s) === 'n/a' || strtolower($s) === 'na') {
            return null;
        }
        $s = str_ireplace(['rp', ' '], '', $s);

        // Jika mengandung koma dan titik, tentukan pemisah desimal berdasarkan posisi terakhir
        $lastComma = strrpos($s, ',');
        $lastDot = strrpos($s, '.');

        if ($lastComma !== false && $lastDot !== false) {
            if ($lastComma > $lastDot) {
                // Format Indonesia: 18.150,50
                $s = str_replace('.', '', $s);
                $s = str_replace(',', '.', $s);
            } else {
                // Format US/PIHPS: 18,150.50
                $s = str_replace(',', '', $s);
            }
        } elseif ($lastComma !== false) {
            // 18,150 (ribuan) vs 18,5 (desimal)
            $after = strlen($s) - $lastComma - 1;
            $s = ($after === 3) ? str_replace(',', '', $s) : str_replace(',', '.', $s);
        } elseif ($lastDot !== false) {
            // 18.150 (ribuan) vs 18.50 (desimal)
            $after = strlen($s) - $lastDot - 1;
            $dotCount = substr_count($s, '.');
            if ($dotCount > 1 || $after === 3) {
                $s = str_replace('.', '', $s);
            }
        }

        if (!is_numeric($s)) {
            return null;
        }
        $val = (float) $s;
        return $val > 0 ? $val : null;
    }

    private function extractHorizontalPihps(
        array $grid,
        array $headerInfo,
        array $commodityLookup,
        string $agg,
        string $sumberData
    ): array {
        $items = [];
        $unmatched = [];
        $warnings = [];
        $nameCol = $headerInfo['name_col'];
        $dateCols = $headerInfo['date_cols'];

        for ($r = $headerInfo['header_row'] + 1; $r < count($grid); $r++) {
            $row = $grid[$r];
            $rawName = trim((string) ($row[$nameCol] ?? ''));
            if ($rawName === '') {
                continue;
            }
            $norm = $this->normalizeName($rawName);
            if (!isset($commodityLookup[$norm])) {
                $unmatched[] = $rawName;
                continue;
            }
            $meta = $commodityLookup[$norm];

            // Kelompokkan observasi berdasarkan bulan 'YYYY-MM-01'
            $buckets = [];
            foreach ($dateCols as $colIdx => $isoDate) {
                $val = $this->parsePriceNumber((string) ($row[$colIdx] ?? ''));
                if ($val === null) {
                    continue;
                }
                $monthKey = substr($isoDate, 0, 7) . '-01';
                $buckets[$monthKey][] = ['date' => $isoDate, 'val' => $val];
            }

            foreach ($buckets as $monthKey => $entries) {
                usort($entries, static fn ($a, $b) => strcmp($a['date'], $b['date']));
                $obsCount = count($entries);
                if ($agg === 'last') {
                    $chosen = (float) $entries[$obsCount - 1]['val'];
                    $note = 'Harga terakhir (' . $entries[$obsCount - 1]['date'] . ')';
                } else {
                    $sum = 0.0;
                    foreach ($entries as $e) {
                        $sum += (float) $e['val'];
                    }
                    $chosen = round($sum / $obsCount, 2);
                    $note = "Rata-rata dari {$obsCount} hari";
                }

                $items[] = [
                    'id_komoditas' => $meta['id'],
                    'nama_komoditas' => $meta['nama'],
                    'satuan' => $meta['satuan'],
                    'nama_sumber' => $rawName,
                    'periode' => $monthKey,
                    'harga' => $chosen,
                    'jumlah_hari' => $obsCount,
                    'catatan' => $note,
                    'sumber_data' => $sumberData !== '' ? $sumberData : 'PIHPS Nasional',
                ];
            }
        }

        if (empty($items)) {
            throw new RuntimeException('Tidak ada baris komoditas penelitian yang cocok dengan 5 komoditas di sistem.');
        }

        // Peringatkan bila suatu bulan hanya berisi sedikit hari observasi
        $partialMonths = [];
        foreach ($items as $it) {
            if ($it['jumlah_hari'] > 1 && $it['jumlah_hari'] < 15) {
                $partialMonths[$it['periode']] = $it['jumlah_hari'];
            }
        }
        foreach ($partialMonths as $m => $days) {
            $warnings[] = "Periode " . format_periode_id($m) . " hanya memiliki {$days} hari observasi (data bulanan parsial).";
        }

        return ['items' => $items, 'unmatched' => $unmatched, 'warnings' => $warnings];
    }

    private function extractVerticalStandard(array $grid, array $commodityLookup, string $defaultSource): array
    {
        $items = [];
        $unmatched = [];
        $warnings = [];
        $skipped = 0;

        foreach ($grid as $idx => $row) {
            if (count($row) < 3) {
                continue;
            }
            if ($idx === 0) {
                $c0 = strtolower($row[0]);
                if (str_contains($c0, 'komoditas') || str_contains($c0, 'nama')) {
                    continue;
                }
            }
            $rawName = trim((string) $row[0]);
            $norm = $this->normalizeName($rawName);
            if (!isset($commodityLookup[$norm])) {
                $unmatched[] = $rawName;
                $skipped++;
                continue;
            }
            $meta = $commodityLookup[$norm];
            $rawDate = $this->parseDateHeader((string) $row[1]);
            $periode = $rawDate ? (substr($rawDate, 0, 7) . '-01') : normalize_periode((string) $row[1]);
            $harga = $this->parsePriceNumber((string) $row[2]);
            $sumber = trim((string) ($row[3] ?? $defaultSource));

            if ($periode === null || $harga === null) {
                $skipped++;
                continue;
            }

            $items[] = [
                'id_komoditas' => $meta['id'],
                'nama_komoditas' => $meta['nama'],
                'satuan' => $meta['satuan'],
                'nama_sumber' => $rawName,
                'periode' => $periode,
                'harga' => round($harga, 2),
                'jumlah_hari' => 1,
                'catatan' => 'Format vertikal',
                'sumber_data' => $sumber !== '' ? $sumber : 'PIHPS Nasional',
            ];
        }

        if ($skipped > 0) {
            $warnings[] = "{$skipped} baris dilewati karena komoditas/periode/harga tidak cocok.";
        }
        if (empty($items)) {
            throw new RuntimeException('Format file tidak dikenali atau tidak ada data valid yang cocok dengan komoditas penelitian.');
        }

        return ['items' => $items, 'unmatched' => array_values(array_unique($unmatched)), 'warnings' => $warnings];
    }
}

