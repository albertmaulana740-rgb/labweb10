<?php
$db = new Database();

// Hapus data (via POST agar aman dari klik link tidak sengaja)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["hapus_id"])) {
    $ok = $db->deleteArtikel((int)$_POST["hapus_id"]);
    $_SESSION["flash"] = $ok ? "Artikel berhasil dihapus." : "Artikel gagal dihapus.";
    header("Location: " . BASE_URL . "/artikel/index");
    exit;
}

$data = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<a href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
<br><br>
<table>
    <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Aksi</th></tr>
    <?php if (!$data): ?>
        <tr><td colspan="6">Belum ada artikel.</td></tr>
    <?php endif; ?>
    <?php foreach ($data as $i => $row): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($row["kategori"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($row["status"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars((string)$row["tag"], ENT_QUOTES, "UTF-8") ?></td>
        <td>
            <a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$row["id"] ?>">Ubah</a>
            <form method="post" style="display:inline"
                  onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="hapus_id" value="<?= (int)$row["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
