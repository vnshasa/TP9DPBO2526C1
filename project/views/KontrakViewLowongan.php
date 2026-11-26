<?php

/** Kontrak View khusus untuk halaman modul lowongan. */
interface KontrakViewLowongan
{
    public function renderDaftarLowongan(string $tableRowsHtml, int $totalData): string;

    public function renderFormLowongan(string $title, string $action, array $formData = []): string;
}
