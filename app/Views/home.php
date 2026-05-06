<?= $this->extend('layout/template') ?>
<?php /** @var array $products */ ?>
<?= $this->section('content') ?>

<div class="bg-linear-to-r from-green-400 via-blue-500 to-purple-600 text-white dark:from-green-600 dark:via-blue-700 dark:to-purple-800">
    <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl font-extrabold sm:text-5xl md:text-6xl">
                Kerajinan Tangan UMKM Lokal
            </h1>
            <p class="mt-3 max-w-md mx-auto text-base text-blue-100 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                Temukan keindahan kerajinan tangan dari komunitas UMKM lokal kami. Produk berkualitas tinggi, unik, dan dibuat dengan cinta.
            </p>
            <div class="mt-5 max-w-md mx-auto sm:flex sm:justify-center md:mt-8">
                <div class="rounded-md shadow">
                    <a href="products" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-blue-600 bg-white hover:bg-gray-50 md:py-4 md:text-lg md:px-10">
                        Lihat Produk
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="py-12 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 dark:text-gray-100 sm:text-4xl">
                Kerajinan Tangan Berkualitas
            </p>
            <p class="mt-4 max-w-2xl text-xl text-gray-500 dark:text-gray-300 lg:mx-auto">
                Jelajahi berbagai produk kerajinan tangan dari UMKM lokal kami, mulai dari tas, topi, hingga dekorasi rumah.
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($products as $p): ?>
            <?= view('layout/product_card', [
                'id' => $p['id'],
                'imageUrl' => base_url('images/products/' . $p['id'] . '.jpg'),
                'title' => esc($p['name']),
                'description' => esc($p['description']),
                'price' => 'Rp ' . number_format($p['price'], 0, ',', '.'),
                'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'
            ]) ?>
            <?php endforeach; ?>
        </div>
    <div>
        <div class="mt-10 flex justify-center">
            <a href="products" class="text-base font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200">
                Lihat Semua Produk
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>