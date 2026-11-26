<?php

require_once __DIR__ . '/models/Kandidat.php';
require_once __DIR__ . '/models/Lowongan.php';
require_once __DIR__ . '/models/DB.php';
require_once __DIR__ . '/models/KontrakModel.php';
require_once __DIR__ . '/models/TabelKandidat.php';
require_once __DIR__ . '/models/KontrakModelLowongan.php';
require_once __DIR__ . '/models/TabelLowongan.php';
require_once __DIR__ . '/views/KontrakView.php';
require_once __DIR__ . '/views/ViewKandidat.php';
require_once __DIR__ . '/views/KontrakViewLowongan.php';
require_once __DIR__ . '/views/ViewLowongan.php';
require_once __DIR__ . '/presenters/KontrakPresenter.php';
require_once __DIR__ . '/presenters/PresenterKandidat.php';
require_once __DIR__ . '/presenters/KontrakPresenterLowongan.php';
require_once __DIR__ . '/presenters/PresenterLowongan.php';

/** Membaca input teks dari form dan menolak input berbentuk array. */
function ambilPostString(string $namaField): string
{
    $nilai = $_POST[$namaField] ?? '';

    if (!is_string($nilai)) {
        throw new InvalidArgumentException('Kolom ' . $namaField . ' harus berupa teks.');
    }

    return trim($nilai);
}

/** Membaca input bilangan bulat dari form. */
function ambilPostInt(string $namaField): int
{
    $nilai = filter_var($_POST[$namaField] ?? null, FILTER_VALIDATE_INT);

    if ($nilai === false) {
        throw new InvalidArgumentException('Kolom ' . $namaField . ' harus berupa bilangan bulat.');
    }

    return (int) $nilai;
}

/** Membuat Presenter Kandidat hanya ketika modul Kandidat dibuka. */
function buatPresenterKandidat(): KontrakPresenter
{
    $model = new TabelKandidat();
    $view = new ViewKandidat();

    return new PresenterKandidat($model, $view);
}

/** Membuat Presenter Lowongan hanya ketika modul Lowongan dibuka. */
function buatPresenterLowongan(): KontrakPresenterLowongan
{
    $model = new TabelLowongan();
    $view = new ViewLowongan();

    return new PresenterLowongan($model, $view);
}

/** Menampilkan pesan kesalahan dengan tautan kembali ke modul terkait. */
function tampilkanError(string $pesan, string $modul): void
{
    http_response_code(400);
    $modulAman = htmlspecialchars($modul, ENT_QUOTES, 'UTF-8');
    $pesanAman = htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8');

    echo '<!doctype html>';
    echo '<html lang="id"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>Terjadi Kesalahan</title>';
    echo '<style>body{font-family:Arial,sans-serif;background:#f4f6fb;color:#243047;padding:32px}.box{max-width:600px;margin:40px auto;background:#fff;padding:28px;border:1px solid #e3e8f2;border-radius:12px}a{color:#3156c9;text-decoration:none;font-weight:bold}</style>';
    echo '</head><body><div class="box"><h2>Data tidak dapat diproses</h2>';
    echo '<p>' . $pesanAman . '</p>';
    echo '<a href="index.php?modul=' . $modulAman . '">Kembali ke daftar</a>';
    echo '</div></body></html>';
}

$metodeRequest = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Request POST dipakai untuk semua aksi Create, Update, dan Delete.
if ($metodeRequest === 'POST') {
    $modulPost = $_POST['modul'] ?? 'kandidat';

    if (!is_string($modulPost) || !in_array($modulPost, ['kandidat', 'lowongan'], true)) {
        $modulPost = 'kandidat';
    }

    $action = $_POST['action'] ?? '';

    try {
        if ($modulPost === 'kandidat') {
            $presenter = buatPresenterKandidat();

            switch ($action) {
                case 'tambah':
                    $presenter->tambahKandidat(
                        ambilPostString('nama'),
                        ambilPostString('posisi'),
                        ambilPostString('domisili'),
                        ambilPostInt('skorTes'),
                        ambilPostInt('pengalamanTahun')
                    );
                    break;

                case 'ubah':
                    $presenter->ubahKandidat(
                        ambilPostInt('id'),
                        ambilPostString('nama'),
                        ambilPostString('posisi'),
                        ambilPostString('domisili'),
                        ambilPostInt('skorTes'),
                        ambilPostInt('pengalamanTahun')
                    );
                    break;

                case 'hapus':
                    $presenter->hapusKandidat(ambilPostInt('id'));
                    break;

                default:
                    throw new InvalidArgumentException('Aksi kandidat tidak dikenali.');
            }
        } else {
            $presenter = buatPresenterLowongan();

            switch ($action) {
                case 'tambah':
                    $presenter->tambahLowongan(
                        ambilPostString('namaPosisi'),
                        ambilPostString('departemen'),
                        ambilPostString('lokasi'),
                        ambilPostString('tipePekerjaan'),
                        ambilPostString('batasLamaran')
                    );
                    break;

                case 'ubah':
                    $presenter->ubahLowongan(
                        ambilPostInt('id'),
                        ambilPostString('namaPosisi'),
                        ambilPostString('departemen'),
                        ambilPostString('lokasi'),
                        ambilPostString('tipePekerjaan'),
                        ambilPostString('batasLamaran')
                    );
                    break;

                case 'hapus':
                    $presenter->hapusLowongan(ambilPostInt('id'));
                    break;

                default:
                    throw new InvalidArgumentException('Aksi lowongan tidak dikenali.');
            }
        }

        // Post/Redirect/Get: mencegah form terkirim ulang saat browser di-refresh.
        header('Location: index.php?modul=' . urlencode($modulPost));
        exit;
    } catch (Throwable $error) {
        $pesan = $error instanceof InvalidArgumentException
            ? $error->getMessage()
            : 'Terjadi kesalahan saat menyimpan data. Periksa database dan data yang dimasukkan.';

        tampilkanError($pesan, $modulPost);
        exit;
    }
}

// Request GET digunakan untuk menampilkan daftar atau form tambah/edit.
$modul = $_GET['modul'] ?? 'kandidat';
if (!is_string($modul) || !in_array($modul, ['kandidat', 'lowongan'], true)) {
    $modul = 'kandidat';
}

$aksi = $_GET['aksi'] ?? 'daftar';
if (!is_string($aksi)) {
    $aksi = 'daftar';
}

$id = null;
if ($aksi === 'form' && isset($_GET['id'])) {
    $idValid = filter_var($_GET['id'], FILTER_VALIDATE_INT);

    if ($idValid === false || $idValid <= 0) {
        tampilkanError('ID data tidak valid.', $modul);
        exit;
    }

    $id = (int) $idValid;
}

try {
    if ($modul === 'lowongan') {
        $presenter = buatPresenterLowongan();
        echo $aksi === 'form'
            ? $presenter->tampilkanFormLowongan($id)
            : $presenter->tampilkanLowongan();
    } else {
        $presenter = buatPresenterKandidat();
        echo $aksi === 'form'
            ? $presenter->tampilkanFormKandidat($id)
            : $presenter->tampilkanKandidat();
    }
} catch (Throwable $error) {
    $pesan = $error instanceof RuntimeException && $error->getMessage() !== ''
        ? $error->getMessage()
        : 'Data yang diminta tidak ditemukan atau halaman tidak dapat ditampilkan.';

    tampilkanError($pesan, $modul);
}
