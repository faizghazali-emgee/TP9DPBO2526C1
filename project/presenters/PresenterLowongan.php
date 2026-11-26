<?php
require_once __DIR__ . '/KontrakPresenterLowongan.php';
require_once __DIR__ . '/../models/KontrakModelLowongan.php';
require_once __DIR__ . '/../views/KontrakViewLowongan.php';

class PresenterLowongan implements KontrakPresenterLowongan {
    private const REDIRECT = 'index.php?module=lowongan';
    private const STATUS_VALID = ['Dibuka', 'Ditutup'];

    private KontrakModelLowongan $model;
    private KontrakViewLowongan $view;

    public function __construct(KontrakModelLowongan $model, KontrakViewLowongan $view) {
        $this->model = $model;
        $this->view = $view;
    }

    /**
     * Helper untuk merakit 1 baris HTML tabel lowongan.
     */
    private function buildRowHtml(int $no, Lowongan $lowongan): string {
        $id = (int)$lowongan->getId();
        $judul = htmlspecialchars($lowongan->getJudul());
        $departemen = htmlspecialchars($lowongan->getDepartemen());
        $lokasi = htmlspecialchars($lowongan->getLokasi());
        $kuota = number_format($lowongan->getKuota()) . ' Orang';
        $gaji = 'Rp ' . number_format($lowongan->getGaji(), 0, ',', '.');
        $status = htmlspecialchars($lowongan->getStatus());
        $badgeClass = $lowongan->getStatus() === 'Dibuka' ? 'badge-open' : 'badge-closed';

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$judul}</strong></td>
            <td>{$departemen}</td>
            <td>{$lokasi}</td>
            <td>{$kuota}</td>
            <td>{$gaji}</td>
            <td><span class='badge {$badgeClass}'>{$status}</span></td>
            <td class='col-actions'>
                <a href='index.php?module=lowongan&screen=edit&id={$id}' class='btn btn-edit'>Edit</a>
                <form method='post' action='index.php' style='display:inline;' onsubmit=\"return confirm('Hapus lowongan ini?')\">
                    <input type='hidden' name='module' value='lowongan'>
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    /**
     * Merakit <option> untuk dropdown status. Dirakit di Presenter agar View tidak perlu foreach.
     */
    private function buildStatusOptionsHtml(string $selected): string {
        $html = '';
        foreach (self::STATUS_VALID as $status) {
            $value = htmlspecialchars($status);
            $attr = $status === $selected ? ' selected' : '';
            $html .= "<option value='{$value}'{$attr}>{$value}</option>";
        }
        return $html;
    }

    public function tampilkanLowongan(): string {
        $listLowongan = $this->model->getAllLowongan();
        $totalLowongan = count($listLowongan);

        $rowsHtml = '';
        if (empty($listLowongan)) {
            $rowsHtml = '<tr><td colspan="8" style="text-align:center;color:#6b7280;padding:24px;">Belum ada data lowongan.</td></tr>';
        } else {
            $no = 1;
            foreach ($listLowongan as $lowongan) {
                $rowsHtml .= $this->buildRowHtml($no, $lowongan);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalLowongan);
    }

    public function tampilkanFormLowongan(?int $id = null): string {
        if ($id !== null) {
            $lowongan = $this->model->getLowonganById($id);
            if ($lowongan === null) {
                header("Location: " . self::REDIRECT);
                exit();
            }

            $formData = [
                'id'         => $lowongan->getId(),
                'judul'      => $lowongan->getJudul(),
                'departemen' => $lowongan->getDepartemen(),
                'lokasi'     => $lowongan->getLokasi(),
                'kuota'      => $lowongan->getKuota(),
                'gaji'       => $lowongan->getGaji(),
            ];
            return $this->view->renderForm(
                "Ubah Data Lowongan",
                "ubah",
                $formData,
                $this->buildStatusOptionsHtml($lowongan->getStatus())
            );
        }

        return $this->view->renderForm(
            "Tambah Lowongan Baru",
            "tambah",
            [],
            $this->buildStatusOptionsHtml('Dibuka')
        );
    }

    private function normalizeStatus(string $status): string {
        return in_array($status, self::STATUS_VALID, true) ? $status : 'Dibuka';
    }

    public function tambahLowongan(string $judul, string $departemen, string $lokasi, int $kuota, int $gaji, string $status): void {
        $this->model->addLowongan($judul, $departemen, $lokasi, $kuota, $gaji, $this->normalizeStatus($status));
        header("Location: " . self::REDIRECT);
        exit();
    }

    public function ubahLowongan(int $id, string $judul, string $departemen, string $lokasi, int $kuota, int $gaji, string $status): void {
        $this->model->updateLowongan($id, $judul, $departemen, $lokasi, $kuota, $gaji, $this->normalizeStatus($status));
        header("Location: " . self::REDIRECT);
        exit();
    }

    public function hapusLowongan(int $id): void {
        $this->model->deleteLowongan($id);
        header("Location: " . self::REDIRECT);
        exit();
    }
}
?>
