<?php

/** Kontrak komunikasi PresenterLowongan dengan Model lowongan. */
interface KontrakModelLowongan
{
    /** @return Lowongan[] */
    public function getAllLowongan(): array;

    public function getLowonganById(int $id): ?Lowongan;

    public function addLowongan(string $namaPosisi, string $departemen, string $lokasi, string $tipePekerjaan, string $batasLamaran): void;

    public function updateLowongan(int $id, string $namaPosisi, string $departemen, string $lokasi, string $tipePekerjaan, string $batasLamaran): void;

    public function deleteLowongan(int $id): void;
}
