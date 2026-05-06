<?php
/** @var array $product */
?>

<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="py-12 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-700 shadow rounded-lg overflow-hidden">
            <div class="px-6 py-8 sm:px-10">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-gray-100">
                            <?= $product['name'] ?>
                        </h1>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-300">
                            Product ID: <?= $product['id'] ?>
                        </p>
                    </div>
                    <div class="rounded-md shadow-sm">
                        <a href="<?= site_url('products') ?>"
                           class="inline-flex items-center justify-center px-5 py-3 text-sm font-medium rounded-md text-gray-700 bg-gray-100 hover:bg-gray-200 dark:text-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700">
                            Back to Products
                        </a>
                    </div>
                </div>

                <div class="mt-8 grid gap-8 lg:grid-cols-3">
                    <div class="lg:col-span-2">
                        <div class="h-80 bg-gray-100 dark:bg-gray-600 rounded-xl overflow-hidden">
                            <img src="<?= base_url('images/products/' . $product['id'] . '.jpg') ?>" alt="<?= $product['name'] ?>" class="w-full h-full object-cover">
                        </div>

                        <div class="mt-6 prose prose-lg text-gray-700 dark:text-gray-300 max-w-none">
                            <p><?= $product['description'] ?></p>
                        </div>
                    </div>

                    <div class="rounded-xl bg-green-50 dark:bg-green-900/30 p-6 border border-green-100 dark:border-green-800 flex flex-col justify-between">
                        <div>
                            <p class="text-sm font-semibold text-green-700 dark:text-green-300">Price</p>
                            <p class="mt-3 text-3xl font-bold text-gray-900 dark:text-gray-100">
                                Rp <?= number_format($product['price'], 0, ',', '.') ?>
                            </p>
                        </div>

                        <a href="https://www.youtube.com/watch?v=dQw4w9WgXcQ&pp=ygUJcmljayByb2xs" target="_blank"
                           class="mt-6 inline-flex w-full justify-center px-5 py-3 text-lg font-semibold rounded-lg text-white bg-green-600 hover:bg-green-700 transition">
                            Buy Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>