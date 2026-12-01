<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<style>
  body { font-family: Arial, sans-serif; margin: 0; }
  header { background: #2c3e50; color: #fff; padding: 10px 20px; }
  .layout { display: flex; min-height: 70vh; }
  nav { width: 200px; background: #ecf0f1; padding: 15px; }
  nav a { display: block; margin-bottom: 10px; text-decoration: none; color: #2c3e50; }
  main { flex: 1; padding: 20px; }
  footer { background: #2c3e50; color: #fff; text-align: center; padding: 10px; }
  table { border-collapse: collapse; }
  td, th { padding: 6px 10px; border: 1px solid #ccc; vertical-align: top; }
  .flash { background: #dff0d8; padding: 8px 12px; border: 1px solid #b2d8a8; }
</style>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
