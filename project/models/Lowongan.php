<?php

/** Entity untuk menyimpan data satu lowongan pekerjaan. */
class Lowongan
{
    private int $id;
    private string $namaPosisi;
    private string $departemen;
    private string $lokasi;
    private string $tipePekerjaan;
    private string $batasLamaran;

    public function __construct(
        int $id,
        string $namaPosisi,
        string $departemen,
        string $lokasi,
        string $tipePekerjaan,
        string $batasLamaran
    ) {
        $this->id = $id;
        $this->namaPosisi = $namaPosisi;
        $this->departemen = $departemen;
        $this->lokasi = $lokasi;
        $this->tipePekerjaan = $tipePekerjaan;
        $this->batasLamaran = $batasLamaran;
    }

    public function getId(): int { return $this->id; }
    public function getNamaPosisi(): string { return $this->namaPosisi; }
    public function getDepartemen(): string { return $this->departemen; }
    public function getLokasi(): string { return $this->lokasi; }
    public function getTipePekerjaan(): string { return $this->tipePekerjaan; }
    public function getBatasLamaran(): string { return $this->batasLamaran; }
}
