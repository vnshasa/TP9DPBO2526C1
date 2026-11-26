<?php

require_once __DIR__ . '/KontrakViewLowongan.php';

/** Strict Passive View untuk modul lowongan. */
class ViewLowongan implements KontrakViewLowongan
{
    private function readTemplate(string $fileName): string
    {
        $path = __DIR__ . '/../template/' . $fileName;
        $content = file_get_contents($path);
        if ($content === false) {
            throw new RuntimeException('Template tidak dapat dibaca: ' . $fileName);
        }

        return $content;
    }

    public function renderDaftarLowongan(string $tableRowsHtml, int $totalData): string
    {
        $template = $this->readTemplate('lowongan_daftar.html');
        $tokens = [
            '{{TABLE_ROWS}}' => $tableRowsHtml,
            '{{TOTAL_DATA}}' => (string) $totalData,
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }

    public function renderFormLowongan(string $title, string $action, array $formData = []): string
    {
        $template = $this->readTemplate('lowongan_form.html');
        $tokens = [
            '{{FORM_TITLE}}' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
            '{{ACTION}}' => htmlspecialchars($action, ENT_QUOTES, 'UTF-8'),
            '{{ID}}' => htmlspecialchars((string) ($formData['id'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{NAMA_POSISI}}' => htmlspecialchars((string) ($formData['namaPosisi'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{DEPARTEMEN}}' => htmlspecialchars((string) ($formData['departemen'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{LOKASI}}' => htmlspecialchars((string) ($formData['lokasi'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{TIPE_PEKERJAAN}}' => htmlspecialchars((string) ($formData['tipePekerjaan'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{BATAS_LAMARAN}}' => htmlspecialchars((string) ($formData['batasLamaran'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{FULLTIME_SELECTED}}' => ($formData['tipePekerjaan'] ?? '') === 'Full-time' ? 'selected' : '',
            '{{PARTTIME_SELECTED}}' => ($formData['tipePekerjaan'] ?? '') === 'Part-time' ? 'selected' : '',
            '{{CONTRACT_SELECTED}}' => ($formData['tipePekerjaan'] ?? '') === 'Contract' ? 'selected' : '',
            '{{INTERNSHIP_SELECTED}}' => ($formData['tipePekerjaan'] ?? '') === 'Internship' ? 'selected' : '',
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }
}
