<?= $this->extend('Plantilla/layout') ?>

<?= $this->section('title') ?><?= lang('Password.title_reset') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1 class="title"><?= lang('Password.title_reset') ?></h1>

<p><?= lang('Password.reset_requested') ?></p>

<?= $this->endSection() ?>