<div class="bg-white dark:bg-gray-700 overflow-hidden shadow rounded-lg">
    <div class="h-48 bg-gray-200 dark:bg-gray-600 flex items-center justify-center overflow-hidden">
        <?php if (! empty($imageUrl)): ?>
            <img src="<?= esc($imageUrl) ?>" alt="<?= esc($title ?? 'Product image') ?>" class="w-full h-full object-cover">
        <?php else: ?>
            <svg class="h-24 w-24 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $icon ?? 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' ?>" />
            </svg>
        <?php endif ?>
    </div>
    <div class="p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100"><?= $title ?? 'Product Title' ?></h3>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-300"><?= $description ?? 'Product description goes here.' ?></p>
        <div class="mt-4 flex items-center justify-between">
            <span class="text-lg font-medium text-gray-900 dark:text-gray-100"><?= $price ?? 'Rp 0' ?></span>
            <a href="<?= esc($link ?? '#') ?>" class="bg-green-600 hover:bg-green-700 dark:bg-green-500 dark:hover:bg-green-600 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                <?= esc($buttonText ?? 'Lihat Detail') ?>
            </a>
        </div>
    </div>
</div>