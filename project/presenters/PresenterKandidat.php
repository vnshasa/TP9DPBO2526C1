<?php

require_once __DIR__ . '/KontrakPresenter.php';
require_once __DIR__ . '/../models/KontrakModel.php';
require_once __DIR__ . '/../views/KontrakView.php';

/** Presenter kandidat menangani business logic dan menyiapkan data siap tampil. */
class PresenterKandidat implements KontrakPresenter
{
    private KontrakModel $model;
    private KontrakView $view;

    public function __construct(KontrakModel $model, KontrakView $view)
    {
        $this->model = $model;
        $this->view = $view;
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    private function panjangTeks(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    }

    /** Presenter merakit satu baris tabel agar View tetap pasif. */
    private function buildRowHtml(int $no, Kandidat $kandidat): string
    {
        $id = (int) $kandidat->getId();
        $nama = $this->escape($kandidat->getNama());
        $posisi = $this->escape($kandidat->getPosisi());
        $domisili = $this->escape($kandidat->getDomisili());
        $skorTes = $kandidat->getSkorTes();
        $pengalaman = $kandidat->getPengalamanTahun();

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$nama}</strong></td>
            <td>{$posisi}</td>
            <td>{$domisili}</td>
            <td>{$skorTes} / 100</td>
            <td>{$pengalaman} Tahun</td>
            <td class='col-actions'>
                <a href='index.php?modul=kandidat&amp;aksi=form&amp;id={$id}' class='btn btn-edit'>Edit</a>
                <form method='post' action='index.php' style='display:inline;' onsubmit=\"return confirm('Hapus kandidat ini?')\">
                    <input type='hidden' name='modul' value='kandidat'>
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    public function tampilkanKandidat(): string
    {
        $listKandidat = $this->model->getAllKandidat();
        $totalKandidat = count($listKandidat);
        $rowsHtml = '';

        if (empty($listKandidat)) {
            $rowsHtml = "<tr><td colspan='7' style='text-align:center;color:#6b7280;padding:24px;'>Belum ada data kandidat.</td></tr>";
        } else {
            $no = 1;
            foreach ($listKandidat as $kandidat) {
                $rowsHtml .= $this->buildRowHtml($no, $kandidat);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalKandidat);
    }

    public function tampilkanFormKandidat(?int $id = null): string
    {
        if ($id !== null) {
            $kandidat = $this->model->getKandidatById($id);
            if ($kandidat === null) {
                throw new RuntimeException('Data kandidat yang akan diubah tidak ditemukan.');
            }

            $formData = [
                'id' => $kandidat->getId(),
                'nama' => $kandidat->getNama(),
                'posisi' => $kandidat->getPosisi(),
                'domisili' => $kandidat->getDomisili(),
                'skorTes' => $kandidat->getSkorTes(),
                'pengalamanTahun' => $kandidat->getPengalamanTahun(),
            ];

            return $this->view->renderForm('Ubah Data Kandidat', 'ubah', $formData);
        }

        return $this->view->renderForm('Tambah Kandidat Baru', 'tambah', []);
    }

    public function tambahKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void
    {
        $nama = trim($nama);
        $posisi = trim($posisi);
        $domisili = trim($domisili);

        $this->validasiData($nama, $posisi, $domisili, $skorTes, $pengalamanTahun);
        $this->model->addKandidat($nama, $posisi, $domisili, $skorTes, $pengalamanTahun);
    }

    public function ubahKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void
    {
        if ($id <= 0 || $this->model->getKandidatById($id) === null) {
            throw new InvalidArgumentException('Data kandidat tidak ditemukan atau ID tidak valid.');
        }

        $nama = trim($nama);
        $posisi = trim($posisi);
        $domisili = trim($domisili);
        $this->validasiData($nama, $posisi, $domisili, $skorTes, $pengalamanTahun);

        $this->model->updateKandidat($id, $nama, $posisi, $domisili, $skorTes, $pengalamanTahun);
    }

    public function hapusKandidat(int $id): void
    {
        if ($id <= 0 || $this->model->getKandidatById($id) === null) {
            throw new InvalidArgumentException('Data kandidat tidak ditemukan atau ID tidak valid.');
        }

        $this->model->deleteKandidat($id);
    }

    private function validasiData(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void
    {
        if ($nama === '' || $posisi === '' || $domisili === '') {
            throw new InvalidArgumentException('Nama, posisi, dan domisili wajib diisi.');
        }
        if ($this->panjangTeks($nama) > 100 || $this->panjangTeks($posisi) > 100 || $this->panjangTeks($domisili) > 100) {
            throw new InvalidArgumentException('Nama, posisi, dan domisili maksimal 100 karakter.');
        }
        if ($skorTes < 0 || $skorTes > 100) {
            throw new InvalidArgumentException('Skor tes harus berada di antara 0 sampai 100.');
        }
        if ($pengalamanTahun < 0) {
            throw new InvalidArgumentException('Pengalaman kerja tidak boleh bernilai negatif.');
        }
    }
}
