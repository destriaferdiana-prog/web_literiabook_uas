<?= $this->extend('layouts/main') ?>
<?= $this->section('judul') ?>Dashboard<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<h1>Dashboard</h1>
<p>Selamat datang, <?= esc($nama) ?>. Role Anda: <strong><?= esc($role) ?></strong>.</p>
<?= $this->endSection() ?>