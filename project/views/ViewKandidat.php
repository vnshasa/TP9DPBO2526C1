<?php

require_once __DIR__ . '/KontrakView.php';

/** View Kandidat hanya membaca template dan mengganti placeholder. */
class ViewKandidat implements KontrakView
{
    private string $skinPath;
    private string $formPath;

    public function __construct(string $skinPath = '', string $formPath = '')
    {
        $this->skinPath = $skinPath !== '' ? $skinPath : __DIR__ . '/../template/skin.html';
        $this->formPath = $formPath !== '' ? $formPath : __DIR__ . '/../template/form.html';
    }

    private function readTemplate(string $path): string
    {
        $template = file_get_contents($path);
        if ($template === false) {
            throw new RuntimeException('Template tidak dapat dibaca.');
        }

        return $template;
    }

    public function renderDaftar(string $tableRowsHtml, int $totalData): string
    {
        $template = $this->readTemplate($this->skinPath);
        $tokens = [
            '{{TABLE_ROWS}}' => $tableRowsHtml,
            '{{TOTAL_DATA}}' => (string) $totalData,
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }

    public function renderForm(string $title, string $action, array $formData = []): string
    {
        $template = $this->readTemplate($this->formPath);
        $tokens = [
            '{{FORM_TITLE}}' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
            '{{ACTION}}' => htmlspecialchars($action, ENT_QUOTES, 'UTF-8'),
            '{{ID}}' => htmlspecialchars((string) ($formData['id'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{NAMA}}' => htmlspecialchars((string) ($formData['nama'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{POSISI}}' => htmlspecialchars((string) ($formData['posisi'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{DOMISILI}}' => htmlspecialchars((string) ($formData['domisili'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{SKOR_TES}}' => htmlspecialchars((string) ($formData['skorTes'] ?? 0), ENT_QUOTES, 'UTF-8'),
            '{{PENGALAMAN_TAHUN}}' => htmlspecialchars((string) ($formData['pengalamanTahun'] ?? 0), ENT_QUOTES, 'UTF-8'),
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }
}
