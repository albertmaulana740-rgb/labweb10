<?php
require_once __DIR__ . "/_form.php";

$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$artikel = $id > 0 ? $db->getArtikel($id) : null;

if (!$artikel) {
    http_response_code(404);
    echo "<h2>404 - Artikel tidak ditemukan</h2>";
    return;
}

$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = ambilInputArtikel();
    $errors = validasiArtikel($values);

    if (!$errors) {
        $ok = $db->updateArtikel(
            $id, $values["judul"], $values["kategori"], $values["status"],
            implode(",", $values["tag"]), $values["isi"]
        );
        if ($ok) {
            $_SESSION["flash"] = "Artikel berhasil diubah.";
            header("Location: " . BASE_URL . "/artikel/index");
            exit;
        }
        $errors["judul"] = "Data gagal disimpan.";
    }
} else {
    $values = $artikel;
    $values["tag"] = $artikel["tag"] !== null && $artikel["tag"] !== ""
        ? explode(",", $artikel["tag"]) : [];
}

$form = buatFormArtikel(BASE_URL . "/artikel/ubah?id=" . $id, "Update", $values, $errors);
?>
<h2>Ubah Artikel</h2>
<?php $form->displayForm(); ?>
