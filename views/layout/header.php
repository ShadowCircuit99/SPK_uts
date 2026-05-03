<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK AHP + SAW</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS kamu -->
    <link rel="stylesheet" href="/spk-ahp-saw/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="?page=home">SPK AHP + SAW</a>

    <div class="navbar-nav ms-auto">
        <a class="nav-link" href="?page=home">Home</a>
        <!-- MENU CRUD (disembunyikan karena belum stabil) -->
<!--
<a class="nav-link" href="?page=kriteria">Kriteria</a>
<a class="nav-link" href="?page=alternatif">Alternatif</a>
<a class="nav-link" href="?page=nilai">Nilai</a>
-->
        <a class="nav-link" href="?page=input_ahp">Input AHP</a>

        
        <!-- DASHBOARD (INI PENTING) -->
        <a class="nav-link text-warning" href="?page=ahp">AHP</a>
        <a class="nav-link text-warning" href="?page=saw">SAW</a>
        <a class="nav-link text-warning" href="?page=hasil">Hasil</a>
        <!-- optional: hide menu yang belum stabil -->
    </div>
</nav>