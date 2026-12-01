<?php
require_once __DIR__ . "/_form.php";

$values = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = ambilInputArtikel();
    $errors = validasiArtikel($values);

    if (!$errors) {
        try {
            $db = new Database();
            $ok = $db->insertArtikel(
                $values["judul"], $values["kategori"], $values["status"],
                implode(",", $values["tag"]), $values["isi"]
            );
            if ($ok) {
                $_SESSION["flash"] = "Artikel berhasil ditambahkan.";
                header("Location: " . BASE_URL . "/artikel/index");
                exit;
            }
            $errors["judul"] = "Data gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors["judul"] = "Terjadi kesalahan saat menyimpan data.";
        }
    }
} else {
    $values = ["status" => "draft"];
}

$form = buatFormArtikel(BASE_URL . "/artikel/tambah", "Simpan", $values, $errors);
?>
<h2>Tambah Artikel</h2>
<?php $form->displayForm(); ?>
