<?php

/** Kontrak komunikasi antara PresenterKandidat dan Model kandidat. */
interface KontrakModel
{
    /** @return Kandidat[] */
    public function getAllKandidat(): array;

    public function getKandidatById(int $id): ?Kandidat;

    public function addKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void;

    public function updateKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void;

    public function deleteKandidat(int $id): void;
}
