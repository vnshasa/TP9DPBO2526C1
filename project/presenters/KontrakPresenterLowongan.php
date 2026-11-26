<?php

/** Kontrak method yang disediakan PresenterLowongan untuk entry point aplikasi. */
interface KontrakPresenterLowongan
{
    public function tampilkanLowongan(): string;

    public function tampilkanFormLowongan(?int $id = null): string;

    public function tambahLowongan(string $namaPosisi, string $departemen, string $lokasi, string $tipePekerjaan, string $batasLamaran): void;

    public function ubahLowongan(int $id, string $namaPosisi, string $departemen, string $lokasi, string $tipePekerjaan, string $batasLamaran): void;

    public function hapusLowongan(int $id): void;
}
