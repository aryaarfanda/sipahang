<?php

declare(strict_types=1);

class CommodityController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $model = new Commodity();

        $this->render('commodities/index', [
            'pageTitle' => 'Data Komoditas',
            'breadcrumb' => ['Data Penelitian', 'Komoditas'],
            'items' => $model->allWithStats(),
        ]);
    }

    public function store(): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $nama = trim((string) ($_POST['nama_komoditas'] ?? ''));
        $satuan = trim((string) ($_POST['satuan'] ?? 'kg'));
        $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
        $status = in_array($_POST['status'] ?? 'aktif', ['aktif', 'nonaktif'], true) ? (string) $_POST['status'] : 'aktif';

        if ($nama === '' || $satuan === '') {
            Flash::set('error', 'Nama komoditas dan satuan wajib diisi.');
            $this->redirect('/komoditas');
        }

        $model = new Commodity();
        if ($model->existsByName($nama)) {
            Flash::set('error', "Komoditas '{$nama}' sudah terdaftar.");
            $this->redirect('/komoditas');
        }

        $model->create($nama, $satuan, $deskripsi, $status);
        Flash::set('success', "Komoditas '{$nama}' berhasil ditambahkan.");
        $this->redirect('/komoditas');
    }

    public function update(string $id): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $rowId = (int) $id;
        $model = new Commodity();
        if (!$model->find($rowId)) {
            Flash::set('error', 'Komoditas tidak ditemukan.');
            $this->redirect('/komoditas');
        }

        $nama = trim((string) ($_POST['nama_komoditas'] ?? ''));
        $satuan = trim((string) ($_POST['satuan'] ?? 'kg'));
        $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
        $status = in_array($_POST['status'] ?? 'aktif', ['aktif', 'nonaktif'], true) ? (string) $_POST['status'] : 'aktif';

        if ($nama === '' || $satuan === '') {
            Flash::set('error', 'Nama komoditas dan satuan wajib diisi.');
            $this->redirect('/komoditas');
        }

        if ($model->existsByName($nama, $rowId)) {
            Flash::set('error', "Nama komoditas '{$nama}' sudah digunakan.");
            $this->redirect('/komoditas');
        }

        $model->update($rowId, $nama, $satuan, $deskripsi, $status);
        Flash::set('success', 'Informasi komoditas berhasil diperbarui.');
        $this->redirect('/komoditas');
    }

    public function delete(string $id): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $rowId = (int) $id;
        $model = new Commodity();
        $row = $model->find($rowId);
        if (!$row) {
            Flash::set('error', 'Komoditas tidak ditemukan.');
            $this->redirect('/komoditas');
        }

        if ($model->hasRelations($rowId)) {
            Flash::set('error', "Komoditas '{$row['nama_komoditas']}' tidak dapat dihapus karena sudah memiliki data harga atau riwayat analisis.");
            $this->redirect('/komoditas');
        }

        $model->delete($rowId);
        Flash::set('success', "Komoditas '{$row['nama_komoditas']}' berhasil dihapus.");
        $this->redirect('/komoditas');
    }
}

