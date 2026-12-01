<?php
// Helper bersama untuk tambah & ubah (tidak ada di whitelist route,
// jadi tidak bisa diakses langsung lewat URL router).

function artikelKategori()
{
    return ["Berita" => "Berita", "Tutorial" => "Tutorial", "Opini" => "Opini"];
}

function artikelStatus()
{
    return ["draft" => "Draft", "publish" => "Publish"];
}

function artikelTag()
{
    return ["PHP" => "PHP", "OOP" => "OOP", "MySQL" => "MySQL", "Web" => "Web"];
}

function buatFormArtikel($action, $submit, array $values = [], array $errors = [])
{
    $form = new Form($action, $submit);
    $form->addField("judul", "Judul", "text", [], true);
    $form->addField("kategori", "Kategori", "select", artikelKategori(), true);
    $form->addField("status", "Status", "radio", artikelStatus(), true);
    $form->addField("tag", "Tag", "checkbox", artikelTag());
    $form->addField("isi", "Isi", "textarea", [], true);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

// Ambil + bersihkan input POST
function ambilInputArtikel()
{
    $tag = $_POST["tag"] ?? [];
    if (!is_array($tag)) $tag = [];
    return [
        "judul"    => trim($_POST["judul"] ?? ""),
        "kategori" => trim($_POST["kategori"] ?? ""),
        "status"   => trim($_POST["status"] ?? ""),
        "tag"      => array_values(array_intersect($tag, array_keys(artikelTag()))),
        "isi"      => trim($_POST["isi"] ?? ""),
    ];
}

// Validasi server-side; kembalikan array error (kosong = valid)
function validasiArtikel(array $d)
{
    $err = [];
    if ($d["judul"] === "") $err["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($d["judul"]) > 200) $err["judul"] = "Judul maksimal 200 karakter.";
    if (!array_key_exists($d["kategori"], artikelKategori())) $err["kategori"] = "Kategori tidak valid.";
    if (!array_key_exists($d["status"], artikelStatus())) $err["status"] = "Pilih status.";
    if ($d["isi"] === "") $err["isi"] = "Isi wajib diisi.";
    return $err;
}
