<?php

require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/Lowongan.php';
require_once __DIR__ . '/KontrakModelLowongan.php';

/** Model untuk tabel tambahan lowongan, dengan pola DB yang sama seperti TabelKandidat. */
class TabelLowongan extends DB implements KontrakModelLowongan
{
    private function mapRowToLowongan(array $row): Lowongan
    {
        return new Lowongan(
            (int) $row['id'],
            (string) $row['namaPosisi'],
            (string) $row['departemen'],
            (string) $row['lokasi'],
            (string) $row['tipePekerjaan'],
            (string) $row['batasLamaran']
        );
    }

    public function getAllLowongan(): array
    {
        $query = 'SELECT * FROM lowongan ORDER BY batasLamaran ASC, id DESC';
        $this->executeQuery($query);
        $rows = $this->getAllResult();

        $list = [];
        foreach ($rows as $row) {
            $list[] = $this->mapRowToLowongan($row);
        }

        return $list;
    }

    public function getLowonganById(int $id): ?Lowongan
    {
        $query = 'SELECT * FROM lowongan WHERE id = :id LIMIT 1';
        $this->executeQuery($query, [':id' => $id]);
        $rows = $this->getAllResult();

        if (empty($rows)) {
            return null;
        }

        return $this->mapRowToLowongan($rows[0]);
    }

    public function addLowongan(string $namaPosisi, string $departemen, string $lokasi, string $tipePekerjaan, string $batasLamaran): void
    {
        $query = 'INSERT INTO lowongan (namaPosisi, departemen, lokasi, tipePekerjaan, batasLamaran)
                  VALUES (:namaPosisi, :departemen, :lokasi, :tipePekerjaan, :batasLamaran)';
        $this->executeQuery($query, [
            ':namaPosisi' => $namaPosisi,
            ':departemen' => $departemen,
            ':lokasi' => $lokasi,
            ':tipePekerjaan' => $tipePekerjaan,
            ':batasLamaran' => $batasLamaran,
        ]);
    }

    public function updateLowongan(int $id, string $namaPosisi, string $departemen, string $lokasi, string $tipePekerjaan, string $batasLamaran): void
    {
        $query = 'UPDATE lowongan
                  SET namaPosisi = :namaPosisi,
                      departemen = :departemen,
                      lokasi = :lokasi,
                      tipePekerjaan = :tipePekerjaan,
                      batasLamaran = :batasLamaran
                  WHERE id = :id';
        $this->executeQuery($query, [
            ':id' => $id,
            ':namaPosisi' => $namaPosisi,
            ':departemen' => $departemen,
            ':lokasi' => $lokasi,
            ':tipePekerjaan' => $tipePekerjaan,
            ':batasLamaran' => $batasLamaran,
        ]);
    }

    public function deleteLowongan(int $id): void
    {
        $query = 'DELETE FROM lowongan WHERE id = :id';
        $this->executeQuery($query, [':id' => $id]);
    }
}
