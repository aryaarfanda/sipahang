<?php

declare(strict_types=1);

class HistoryController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();

        $method = trim((string) ($_GET['metode'] ?? ''));
        $commodityId = isset($_GET['komoditas']) && ctype_digit((string) $_GET['komoditas'])
            ? (int) $_GET['komoditas']
            : null;
        $from = (string) ($_GET['dari'] ?? '');
        $to = (string) ($_GET['sampai'] ?? '');
        $fromDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) ? $from : null;
        $toDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $to) ? $to : null;

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        $runModel = new AnalysisRun();
        $commodityModel = new Commodity();

        $total = $runModel->countAll($method !== '' ? $method : null, $commodityId, $fromDate, $toDate);
        $items = $runModel->all($method !== '' ? $method : null, $commodityId, $fromDate, $toDate, $perPage, $offset);

        $this->render('history/index', [
            'pageTitle' => 'Riwayat Analisis & Prediksi',
            'breadcrumb' => ['Riwayat'],
            'items' => $items,
            'commodities' => $commodityModel->allWithStats(),
            'method' => $method,
            'selectedCommodity' => $commodityId,
            'fromRaw' => $from,
            'toRaw' => $to,
            'total' => $total,
            'page' => $page,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ]);
    }
}

