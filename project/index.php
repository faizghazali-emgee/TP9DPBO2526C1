<?php
$module = $_POST['module'] ?? $_GET['module'] ?? 'kandidat';

if ($module === 'lowongan') {
    require_once __DIR__ . '/models/TabelLowongan.php';
    require_once __DIR__ . '/views/ViewLowongan.php';
    require_once __DIR__ . '/presenters/PresenterLowongan.php';

    $model = new TabelLowongan('localhost', 'mvp_kandidat_db', 'root', '');
    $view = new ViewLowongan();
    $presenter = new PresenterLowongan($model, $view);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        $id = (int)($_POST['id'] ?? 0);
        $judul = trim($_POST['judul'] ?? '');
        $departemen = trim($_POST['departemen'] ?? '');
        $lokasi = trim($_POST['lokasi'] ?? '');
        $kuota = max(1, (int)($_POST['kuota'] ?? 1));
        $gaji = max(0, (int)($_POST['gaji'] ?? 0));
        $status = $_POST['status'] ?? 'Dibuka';

        $dataValid = $judul !== '' && $departemen !== '' && $lokasi !== '';

        if ($action === 'tambah' && $dataValid) {
            $presenter->tambahLowongan($judul, $departemen, $lokasi, $kuota, $gaji, $status);
        } elseif ($action === 'ubah' && $id > 0 && $dataValid) {
            $presenter->ubahLowongan($id, $judul, $departemen, $lokasi, $kuota, $gaji, $status);
        } elseif ($action === 'hapus' && $id > 0) {
            $presenter->hapusLowongan($id);
        }
        header("Location: index.php?module=lowongan");
        exit();
    } else {
        $screen = $_GET['screen'] ?? 'list';
        if ($screen === 'add') {
            echo $presenter->tampilkanFormLowongan();
        } elseif ($screen === 'edit' && isset($_GET['id'])) {
            echo $presenter->tampilkanFormLowongan((int)$_GET['id']);
        } else {
            echo $presenter->tampilkanLowongan();
        }
    }
    exit();
}

// ---------------- Modul default: Kandidat ----------------
require_once __DIR__ . '/models/TabelKandidat.php';
require_once __DIR__ . '/views/ViewKandidat.php';
require_once __DIR__ . '/presenters/PresenterKandidat.php';

$model = new TabelKandidat('localhost', 'mvp_kandidat_db', 'root', '');
$view = new ViewKandidat();
$presenter = new PresenterKandidat($model, $view);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $posisi = trim($_POST['posisi'] ?? '');
    $domisili = trim($_POST['domisili'] ?? '');
    $skorTes = min(100, max(0, (int)($_POST['skorTes'] ?? 0)));
    $pengalamanTahun = max(0, (int)($_POST['pengalamanTahun'] ?? 0));

    $dataValid = $nama !== '' && $posisi !== '' && $domisili !== '';

    if ($action === 'tambah' && $dataValid) {
        $presenter->tambahKandidat($nama, $posisi, $domisili, $skorTes, $pengalamanTahun);
    } elseif ($action === 'ubah' && $id > 0 && $dataValid) {
        $presenter->ubahKandidat($id, $nama, $posisi, $domisili, $skorTes, $pengalamanTahun);
    } elseif ($action === 'hapus' && $id > 0) {
        $presenter->hapusKandidat($id);
    }
    header("Location: index.php");
    exit();
} else {
    $screen = $_GET['screen'] ?? 'list';
    if ($screen === 'add') {
        echo $presenter->tampilkanFormKandidat();
    } elseif ($screen === 'edit' && isset($_GET['id'])) {
        echo $presenter->tampilkanFormKandidat((int)$_GET['id']);
    } else {
        echo $presenter->tampilkanKandidat();
    }
}
?>
