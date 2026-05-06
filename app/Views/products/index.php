<?= $this->extend('layout/template') ?>
<?php /** @var array $products */ ?>
<?= $this->section('content') ?>

<div class="py-12 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-base text-green-600 font-semibold tracking-wide uppercase">All Products</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 dark:text-gray-100 sm:text-4xl">
                Koleksi Lengkap Kerajinan Tangan
            </p>
            <p class="mt-4 max-w-2xl text-xl text-gray-500 dark:text-gray-300 lg:mx-auto">
                Temukan semua produk kerajinan tangan berkualitas dari UMKM lokal kami.
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <?php foreach ($products as $product): ?>
                <?= view('layout/product_card', [
                    'id' => $product['id'],
                    'imageUrl' => base_url('images/products/' . $product['id'].".jpg"),
                    'title' => esc($product['name']),
                    'description' => esc($product['description']),
                    'price' => 'Rp ' . number_format($product['price'], 0, ',', '.'),
                    'link' => site_url('products/' . $product['id']),
                    'buttonText' => 'Lihat Detail',
                ]) ?>
            <?php endforeach; ?>
        </div>

        <?php if (empty($products)): ?>
        <div class="mt-10 text-center">
            <p class="text-gray-500 dark:text-gray-400">Belum ada produk tersedia.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>