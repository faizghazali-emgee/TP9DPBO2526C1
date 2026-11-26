<?php
/**
 * Kontrak View Lowongan (Strict Passive View)
 * View tidak mengenal entitas domain, tidak melakukan loop, dan tidak menghitung agregat.
 * Semua data datang dari Presenter dalam bentuk string / int / array scalar yang sudah siap pakai.
 */
interface KontrakViewLowongan {
    public function renderDaftar(string $tableRowsHtml, int $totalData): string;
    public function renderForm(string $title, string $action, array $formData, string $statusOptionsHtml): string;
}
?>
