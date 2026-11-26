<?php

require_once __DIR__ . '/KontrakPresenterLowongan.php';
require_once __DIR__ . '/../models/KontrakModelLowongan.php';
require_once __DIR__ . '/../views/KontrakViewLowongan.php';

/** Presenter untuk modul lowongan pekerjaan. */
class PresenterLowongan implements KontrakPresenterLowongan
{
    private KontrakModelLowongan $model;
    private KontrakViewLowongan $view;

    public function __construct(KontrakModelLowongan $model, KontrakViewLowongan $view)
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

    private function buildRowHtml(int $no, Lowongan $lowongan): string
    {
        $id = (int) $lowongan->getId();
        $namaPosisi = $this->escape($lowongan->getNamaPosisi());
        $departemen = $this->escape($lowongan->getDepartemen());
        $lokasi = $this->escape($lowongan->getLokasi());
        $tipePekerjaan = $this->escape($lowongan->getTipePekerjaan());
        $batasLamaran = $this->escape($lowongan->getBatasLamaran());

        return "<tr>
            <td>{$no}</td>
            <td><strong>{$namaPosisi}</strong></td>
            <td>{$departemen}</td>
            <td>{$lokasi}</td>
            <td>{$tipePekerjaan}</td>
            <td>{$batasLamaran}</td>
            <td class='actions'>
                <a class='link-edit' href='index.php?modul=lowongan&amp;aksi=form&amp;id={$id}'>Edit</a>
                <form class='inline-form' method='post' action='index.php' onsubmit=\"return confirm('Hapus lowongan ini?')\">
                    <input type='hidden' name='modul' value='lowongan'>
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button class='link-delete' type='submit'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    public function tampilkanLowongan(): string
    {
        $listLowongan = $this->model->getAllLowongan();
        $totalLowongan = count($listLowongan);
        $rowsHtml = '';

        if (empty($listLowongan)) {
            $rowsHtml = "<tr><td colspan='7' class='empty-state'>Belum ada data lowongan.</td></tr>";
        } else {
            $no = 1;
            foreach ($listLowongan as $lowongan) {
                $rowsHtml .= $this->buildRowHtml($no, $lowongan);
                $no++;
            }
        }

        return $this->view->renderDaftarLowongan($rowsHtml, $totalLowongan);
    }

    public function tampilkanFormLowongan(?int $id = null): string
    {
        if ($id !== null) {
            $lowongan = $this->model->getLowonganById($id);
            if ($lowongan === null) {
                throw new RuntimeException('Data lowongan yang akan diubah tidak ditemukan.');
            }

            $formData = [
                'id' => $lowongan->getId(),
                'namaPosisi' => $lowongan->getNamaPosisi(),
                'departemen' => $lowongan->getDepartemen(),
                'lokasi' => $lowongan->getLokasi(),
                'tipePekerjaan' => $lowongan->getTipePekerjaan(),
                'batasLamaran' => $lowongan->getBatasLamaran(),
            ];

            return $this->view->renderFormLowongan('Ubah Data Lowongan', 'ubah', $formData);
        }

        return $this->view->renderFormLowongan('Tambah Lowongan Baru', 'tambah', []);
    }

    public function tambahLowongan(string $namaPosisi, string $departemen, string $lokasi, string $tipePekerjaan, string $batasLamaran): void
    {
        $namaPosisi = trim($namaPosisi);
        $departemen = trim($departemen);
        $lokasi = trim($lokasi);
        $tipePekerjaan = trim($tipePekerjaan);
        $batasLamaran = trim($batasLamaran);

        $this->validasiData($namaPosisi, $departemen, $lokasi, $tipePekerjaan, $batasLamaran);
        $this->model->addLowongan($namaPosisi, $departemen, $lokasi, $tipePekerjaan, $batasLamaran);
    }

    public function ubahLowongan(int $id, string $namaPosisi, string $departemen, string $lokasi, string $tipePekerjaan, string $batasLamaran): void
    {
        if ($id <= 0 || $this->model->getLowonganById($id) === null) {
            throw new InvalidArgumentException('Data lowongan tidak ditemukan atau ID tidak valid.');
        }

        $namaPosisi = trim($namaPosisi);
        $departemen = trim($departemen);
        $lokasi = trim($lokasi);
        $tipePekerjaan = trim($tipePekerjaan);
        $batasLamaran = trim($batasLamaran);
        $this->validasiData($namaPosisi, $departemen, $lokasi, $tipePekerjaan, $batasLamaran);

        $this->model->updateLowongan($id, $namaPosisi, $departemen, $lokasi, $tipePekerjaan, $batasLamaran);
    }

    public function hapusLowongan(int $id): void
    {
        if ($id <= 0 || $this->model->getLowonganById($id) === null) {
            throw new InvalidArgumentException('Data lowongan tidak ditemukan atau ID tidak valid.');
        }

        $this->model->deleteLowongan($id);
    }

    private function validasiData(string $namaPosisi, string $departemen, string $lokasi, string $tipePekerjaan, string $batasLamaran): void
    {
        if ($namaPosisi === '' || $departemen === '' || $lokasi === '' || $tipePekerjaan === '' || $batasLamaran === '') {
            throw new InvalidArgumentException('Semua kolom lowongan wajib diisi.');
        }
        if ($this->panjangTeks($namaPosisi) > 100 || $this->panjangTeks($departemen) > 100 || $this->panjangTeks($lokasi) > 100) {
            throw new InvalidArgumentException('Nama posisi, departemen, dan lokasi maksimal 100 karakter.');
        }
        if ($this->panjangTeks($tipePekerjaan) > 30) {
            throw new InvalidArgumentException('Tipe pekerjaan maksimal 30 karakter.');
        }

        $tipeYangDiizinkan = ['Full-time', 'Part-time', 'Contract', 'Internship'];
        if (!in_array($tipePekerjaan, $tipeYangDiizinkan, true)) {
            throw new InvalidArgumentException('Tipe pekerjaan tidak valid.');
        }

        $tanggal = DateTime::createFromFormat('!Y-m-d', $batasLamaran);
        $kesalahanTanggal = DateTime::getLastErrors();
        if ($tanggal === false || ($kesalahanTanggal !== false && ($kesalahanTanggal['warning_count'] > 0 || $kesalahanTanggal['error_count'] > 0)) || $tanggal->format('Y-m-d') !== $batasLamaran) {
            throw new InvalidArgumentException('Batas lamaran harus menggunakan tanggal yang valid.');
        }
    }
}
