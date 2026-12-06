
<?php
session_start();

if (
    !isset($_SESSION["id_user"]) ||
    $_SESSION["role"] != "admin"
) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/database.php";

// Proses hapus riwayat pengajuan
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["hapus_pengajuan"])) {
    $id_application = (int) $_POST["id_application"];

    try {
        // Cek apakah surat sudah diterbitkan
        $cek = $conn->prepare("
            SELECT COUNT(*)
            FROM issued_letters
            WHERE id_application = ?
        ");
        $cek->execute([$id_application]);

        if ($cek->fetchColumn() > 0) {
            header("Location: riwayat_pengajuan.php?pesan=terbit");
            exit;
        }

        $conn->beginTransaction();

        // Hapus catatan verifikasi
        $hapus_log = $conn->prepare("
            DELETE FROM approval_logs
            WHERE id_application = ?
        ");
        $hapus_log->execute([$id_application]);

        // Hapus pengajuan
        $hapus = $conn->prepare("
            DELETE FROM applications
            WHERE id_application = ?
        ");
        $hapus->execute([$id_application]);

        $conn->commit();

        header("Location: riwayat_pengajuan.php?pesan=berhasil");
        exit;

    } catch (PDOException $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        header("Location: riwayat_pengajuan.php?pesan=gagal");
        exit;
    }
}

$query = $conn->query("
    SELECT
        a.id_application,
        u.nama_lengkap,
        u.nim,
        COALESCE(lt.nama_surat, a.jenis_surat_lainnya) AS jenis_surat,
        a.tanggal_pengajuan,
        a.status_pengajuan
    FROM applications a
    JOIN users u ON a.id_user = u.id_user
    LEFT JOIN letter_types lt
        ON a.id_letter_type = lt.id_letter_type
    ORDER BY a.tanggal_pengajuan DESC
");

$riwayat = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengajuan - SIPAS Informatika</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <style>
        .page-heading {
            margin-bottom: 25px;
        }

        .table-container {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
            margin-top: 20px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        .data-table th,
        .data-table td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }

        .data-table th {
            background: #f5f7fb;
            color: #444;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .detail-link {
            display: inline-block;
            padding: 7px 14px;
            background: #eaf1ff;
            color: #2563eb;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
        }

        .detail-link:hover {
            background: #dce8ff;
        }

        .btn-hapus {
            display: inline-block;
            padding: 7px 12px;
            background: #FEE2E2;
            color: #B91C1C;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            margin-left: 4px;
        }

        .btn-hapus:hover {
            background: #FECACA;
        }

        .status-label {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            background: #f1f3f5;
            color: #555;
        }

        .status-menunggu_verifikasi {
            background: #fff4d6;
            color: #946200;
        }

        .status-perlu_perbaikan {
            background: #fff0e6;
            color: #c45b16;
        }

        .status-disetujui {
            background: #e5f7ed;
            color: #21834b;
        }

        .status-ditolak {
            background: #feecec;
            color: #c62828;
        }

        .status-selesai {
            background: #e8efff;
            color: #2856b6;
        }

        .pesan {
            margin-top: 20px;
            padding: 12px 15px;
            border-radius: 7px;
            font-size: 13px;
        }

        .pesan-berhasil {
            background: #DCFCE7;
            color: #166534;
        }

        .pesan-gagal {
            background: #FEE2E2;
            color: #991B1B;
        }

        .pesan-info {
            background: #FEF3C7;
            color: #92400E;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <img
            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ9YcTImabDnZNSKtDQ6Tj8eE4NVcJenuOz9DLZuuYAXA&amp;s=10"
            alt="Logo Informatika"
            style="
                width: 45px;
                height: 45px;
                object-fit: contain;
                border-radius: 50%;
                background: white;
                padding: 3px;
                box-sizing: border-box;
            "
        >

        <div>
            <h2>SIPAS</h2>
            <p>INFORMATIKA UNTAN</p>
        </div>
    </div>

    <div class="sidebar-label">MENU UTAMA</div>

    <nav>
        <a href="dashboard.php">
            <span class="menu-icon">⌂</span>
            Dashboard
        </a>
        <a href="data_pengajuan.php">
            <span class="menu-icon">▤</span>
            Data Pengajuan
        </a>
        <a href="data_mahasiswa.php">
            <span class="menu-icon">♙</span>
            Data Mahasiswa
        </a>
        <a href="riwayat_pengajuan.php" class="active">
            <span class="menu-icon">◷</span>
            Riwayat Pengajuan
        </a>
        <a href="terbitkan_surat.php">
            <span class="menu-icon">▣</span>
            Penerbitan Surat
        </a>
        <a href="riwayat_surat.php">
            <span class="menu-icon">▥</span>
            Riwayat Surat Terbit
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a href="../logout.php">
            <span class="menu-icon">↪</span>
            Keluar
        </a>
    </div>
</div>

<div class="main-content">

    <header class="topbar">
        <div>
            <h2>Riwayat Pengajuan</h2>
            <p>Seluruh riwayat pengajuan surat mahasiswa</p>
        </div>

        <div class="admin-profile">
            <div class="profile-avatar">A</div>
            <div>
                <strong><?= htmlspecialchars($_SESSION["nama_lengkap"]) ?></strong>
                <span>Administrator</span>
            </div>
        </div>
    </header>

    <?php if (isset($_GET["pesan"])): ?>
        <?php if ($_GET["pesan"] === "berhasil"): ?>
            <div class="pesan pesan-berhasil">
                Riwayat pengajuan berhasil dihapus.
            </div>
        <?php elseif ($_GET["pesan"] === "terbit"): ?>
            <div class="pesan pesan-info">
                Riwayat tidak dapat dihapus karena surat sudah diterbitkan.
            </div>
        <?php else: ?>
            <div class="pesan pesan-gagal">
                Riwayat pengajuan gagal dihapus.
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Mahasiswa</th>
                    <th>NIM</th>
                    <th>Jenis Surat</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Status</th>
                    <th>Detail</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($riwayat) > 0): ?>
                    <?php $no = 1; ?>

                    <?php foreach ($riwayat as $data): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($data["nama_lengkap"]); ?></td>
                            <td><?= htmlspecialchars($data["nim"] ?? "-"); ?></td>
                            <td><?= htmlspecialchars($data["jenis_surat"] ?? "-"); ?></td>
                            <td><?= htmlspecialchars($data["tanggal_pengajuan"]); ?></td>

                            <td>
                                <span class="status-label status-<?= htmlspecialchars($data["status_pengajuan"]); ?>">
                                    <?= htmlspecialchars(ucwords(str_replace("_", " ", $data["status_pengajuan"]))); ?>
                                </span>
                            </td>

                            <td>
                                <a
                                    href="detail_pengajuan.php?id=<?= (int) $data["id_application"]; ?>"
                                    class="detail-link"
                                >
                                    Lihat Detail
                                </a>
                            </td>

                            <td>
                                <form
                                    method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus riwayat pengajuan ini? Catatan verifikasi terkait juga akan dihapus.');"
                                >
                                    <input
                                        type="hidden"
                                        name="id_application"
                                        value="<?= (int) $data["id_application"]; ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="hapus_pengajuan"
                                        class="btn-hapus"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align:center;">
                            Belum ada riwayat pengajuan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
