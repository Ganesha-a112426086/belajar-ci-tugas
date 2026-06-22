<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container py-5">
    <div class="text-center">
        <h2>Keranjang Pesanan</h2>
        <p class="text-muted">Ini adalah halaman untuk melihat semua pesanan yang belum diselesaikan.</p>
        <a href="<?= base_url('/menu'); ?>" class="btn btn-warning mt-3">Kembali ke Menu</a>
    </div>
</div>
<?= $this->endSection(); ?>