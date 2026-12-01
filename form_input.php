<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "email");
$form->addField("pass", "Password", "password");
$form->addField("tgl_lahir", "Tanggal Lahir", "date");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen",
    "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"
]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea");

// Menampilkan kembali data POST (dengan escaping oleh class Form)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $form->setValues($_POST);
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title></head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>

<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
<h3>Data yang dikirim</h3>
<pre><?= htmlspecialchars(print_r(array_diff_key($_POST, ["pass" => 1]), true), ENT_QUOTES, "UTF-8") ?></pre>
<?php endif; ?>
</body>
</html>
