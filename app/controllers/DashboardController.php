<?php

declare(strict_types=1);

class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();

        $commodityModel = new Commodity();
        $priceModel = new CommodityPrice();
        $inflationModel = new Inflation();
        $solarModel = new Solar();
        $runModel = new AnalysisRun();
        $prophetModel = new ProphetResult();
        $pythonSvc = new PythonService();

        $cfg = require dirname(__DIR__, 2) . '/config/app.php';
        $defaultSolarType = (string) $cfg['research']['default_solar_type'];

        $selectedCommodity = isset($_GET['komoditas']) && ctype_digit((string) $_GET['komoditas'])
            ? (int) $_GET['komoditas']
            : null;

        $commodities = $commodityModel->allWithStats();
        $totalKomoditas = count($commodities);
        $totalHarga = $priceModel->countAll();
        $totalInflasi = $inflationModel->countAll();
        $totalSolar = $solarModel->countAll();

        $latestInflasi = $inflationModel->latest();
        $latestSolar = $solarModel->latest($defaultSolarType);
        $priceChart = $priceModel->getDashboardChartData($selectedCommodity, 24);
        $inflationSeries = $inflationModel->getSeries(18);
        $solarSeries = $solarModel->getSeries($defaultSolarType, 18);
        $recentRuns = $runModel->recent(6);
        $latestPrediction = $prophetModel->latestSuccessful();
        $pythonOnline = $pythonSvc->health();
        $simulationCount = $priceModel->countSimulationRows();

        $this->render('dashboard/index', [
            'pageTitle' => 'Dashboard',
            'breadcrumb' => ['Dashboard'],
            'totalKomoditas' => $totalKomoditas,
            'totalHarga' => $totalHarga,
            'totalInflasi' => $totalInflasi,
            'totalSolar' => $totalSolar,
            'commodities' => $commodities,
            'selectedCommodity' => $selectedCommodity,
            'latestInflasi' => $latestInflasi,
            'latestSolar' => $latestSolar,
            'priceChart' => $priceChart,
            'inflationSeries' => $inflationSeries,
            'solarSeries' => $solarSeries,
            'recentRuns' => $recentRuns,
            'latestPrediction' => $latestPrediction,
            'pythonOnline' => $pythonOnline,
            'simulationCount' => $simulationCount,
        ]);
    }
}

