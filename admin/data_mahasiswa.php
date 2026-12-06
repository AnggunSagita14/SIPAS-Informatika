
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

// PROSES HAPUS MAHASISWA
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["hapus_mahasiswa"])) {

    $id_user = (int) $_POST["id_user"];

    $hapus = $conn->prepare("
        DELETE FROM users
        WHERE id_user = ?
        AND nim IS NOT NULL
        AND TRIM(nim) <> ''
        AND NOT EXISTS (
            SELECT 1
            FROM applications
            WHERE applications.id_user = users.id_user
        )
    ");

    $hapus->execute([$id_user]);

    $pesan = $hapus->rowCount() > 0 ? "berhasil" : "gagal";

    header("Location: data_mahasiswa.php?pesan=" . $pesan);
    exit;
}

// AMBIL DATA MAHASISWA
$query = $conn->query("
    SELECT
        u.id_user,
        u.nim,
        u.nama_lengkap,
        u.no_hp,
        COUNT(a.id_application) AS jumlah_pengajuan
    FROM users u
    LEFT JOIN applications a
        ON u.id_user = a.id_user
    WHERE u.nim IS NOT NULL
    AND TRIM(u.nim) <> ''
    GROUP BY
        u.id_user,
        u.nim,
        u.nama_lengkap,
        u.no_hp
    ORDER BY u.nama_lengkap ASC
");

$mahasiswa = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - SIPAS Informatika</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <style>
        .table-container {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .data-table th,
        .data-table td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .data-table th {
            background: #f5f7fb;
            color: #444;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .btn-hapus {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-hapus:hover {
            background: #b02a37;
        }

        .pesan {
            padding: 12px 16px;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .pesan-berhasil {
            background: #d1e7dd;
            color: #0f5132;
        }

        .pesan-gagal {
            background: #f8d7da;
            color: #842029;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <div class="sidebar-header">
        <img
            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ9YcTImabDnZNSKtDQ6Tj8eE4NVcJenuOz9DLZuuYAXA&s=10"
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

        <a href="data_mahasiswa.php" class="active">
            <span class="menu-icon">♙</span>
            Data Mahasiswa
        </a>

        <a href="riwayat_pengajuan.php">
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
            <h2>Data Mahasiswa</h2>
            <p>Daftar identitas mahasiswa Informatika</p>
        </div>

        <div class="admin-profile">
            <div class="profile-avatar">A</div>
            <div>
                <strong><?= htmlspecialchars($_SESSION["nama_lengkap"]) ?></strong>
                <span>Administrator</span>
            </div>
        </div>
    </header>

    <div class="table-container">

        <?php if (isset($_GET["pesan"]) && $_GET["pesan"] === "berhasil"): ?>
            <div class="pesan pesan-berhasil">
                Data mahasiswa berhasil dihapus.
            </div>
        <?php elseif (isset($_GET["pesan"]) && $_GET["pesan"] === "gagal"): ?>
            <div class="pesan pesan-gagal">
                Data tidak dapat dihapus karena mahasiswa masih memiliki pengajuan atau data tidak ditemukan.
            </div>
        <?php endif; ?>

        <table class="data-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama Lengkap</th>
                    <th>No. HP</th>
                    <th>Jumlah Pengajuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($mahasiswa) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($mahasiswa as $mhs): ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td>
                                <?= htmlspecialchars($mhs["nim"] ?? "-"); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($mhs["nama_lengkap"]); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($mhs["no_hp"] ?? "-"); ?>
                            </td>

                            <td>
                                <?= (int) $mhs["jumlah_pengajuan"]; ?> pengajuan
                            </td>

                            <td>
                                <form method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')">

                                    <input
                                        type="hidden"
                                        name="id_user"
                                        value="<?= (int) $mhs["id_user"]; ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="hapus_mahasiswa"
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
                        <td colspan="6" style="text-align:center;">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>
