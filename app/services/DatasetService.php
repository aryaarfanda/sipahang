<?php

declare(strict_types=1);

class DatasetService
{
    public function computeHash(array $rows): string
    {
        return hash('sha256', (string) json_encode($rows, JSON_UNESCAPED_UNICODE));
    }

    public function buildRegressionDataset(
        int $commodityId,
        string $jenisBbm,
        ?string $from = null,
        ?string $to = null
    ): array {
        $priceModel = new CommodityPrice();
        $rows = $priceModel->getJoinedRegressionDataset($commodityId, $jenisBbm, $from, $to);

        $normalized = [];
        foreach ($rows as $row) {
            $normalized[] = [
                'periode' => (string) $row['periode'],
                'nilai_inflasi' => (float) $row['nilai_inflasi'],
                'harga_solar' => (float) $row['harga_solar'],
                'harga_aktual' => (float) $row['harga_aktual'],
            ];
        }

        // Hitung berapa periode harga yang tidak cocok dengan inflasi/solar
        $totalCommodityPeriods = count($priceModel->getSeriesByCommodity($commodityId, $from, $to));
        $dropped = max(0, $totalCommodityPeriods - count($normalized));

        return [
            'rows' => $normalized,
            'count' => count($normalized),
            'dropped' => $dropped,
            'periode_mulai' => $normalized[0]['periode'] ?? null,
            'periode_akhir' => $normalized ? $normalized[count($normalized) - 1]['periode'] : null,
            'hash' => $this->computeHash($normalized),
        ];
    }

    public function buildProphetDataset(int $commodityId, ?string $from = null, ?string $to = null): array
    {
        $priceModel = new CommodityPrice();
        $rows = $priceModel->getSeriesByCommodity($commodityId, $from, $to);

        $normalized = [];
        foreach ($rows as $row) {
            $normalized[] = [
                'periode' => (string) $row['periode'],
                'nilai_inflasi' => null,
                'harga_solar' => null,
                'harga_aktual' => (float) $row['harga'],
            ];
        }

        return [
            'rows' => $normalized,
            'count' => count($normalized),
            'periode_mulai' => $normalized[0]['periode'] ?? null,
            'periode_akhir' => $normalized ? $normalized[count($normalized) - 1]['periode'] : null,
            'hash' => $this->computeHash($normalized),
        ];
    }
}

