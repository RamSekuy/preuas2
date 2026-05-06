<?php
$current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

function isActiveHome(){
    global $current;
    return $current === '/';
}

function isActiveProducts(){
    global $current;
    return str_starts_with($current, '/products');
}

function navClass(bool $isActive){
    return $isActive
        ? "border-indigo-500 text-gray-100 dark:text-gray-200"
        : "border-transparent text-gray-300 dark:text-gray-400 hover:border-gray-300 hover:text-gray-100 dark:hover:text-gray-200";
}

function navClassMobile(bool $isActive){
    return $isActive
        ? "bg-indigo-50 dark:bg-indigo-900 border-indigo-500 text-indigo-700 dark:text-indigo-300"
        : "border-transparent text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 hover:border-gray-300 hover:text-gray-700 dark:hover:text-gray-200";
}
?>

<nav class="bg-gray-800 shadow-lg dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Logo -->
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="/" class="text-xl font-bold text-indigo-400 dark:text-indigo-300">
                        KerajinTangan
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                    <a href="/"
                       class="<?= navClass(isActiveHome()) ?> inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                       Beranda
                    </a>

                    <a href="/products"
                       class="<?= navClass(isActiveProducts()) ?> inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                       Produk
                    </a>
                </div>
            </div>

            <!-- Desktop Right -->
            <div class="hidden sm:flex sm:items-center">
                <button class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white px-3 py-2 rounded-md text-sm font-medium">
                    Sign In
                </button>
            </div>

            <!-- Mobile button -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button id="mobile-menu-button" type="button"
                    class="bg-gray-800 dark:bg-gray-900 inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700">

                    <svg id="open-icon" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                    <svg id="close-icon" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div class="hidden sm:hidden" id="mobile-menu">
        <div class="pt-2 pb-3 space-y-1 bg-gray-800 dark:bg-gray-900">
            <a href="/"
               class="<?= navClassMobile(isActiveHome()) ?> block pl-3 pr-4 py-2 border-l-4 text-base font-medium">
               Beranda
            </a>

            <a href="/products"
               class="<?= navClassMobile(isActiveProducts()) ?> block pl-3 pr-4 py-2 border-l-4 text-base font-medium">
               Produk
            </a>
        </div>

        <div class="pt-4 pb-3 border-t border-gray-200 dark:border-gray-700 bg-gray-800 dark:bg-gray-900">
            <div class="flex items-center px-4">
                <button class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white px-3 py-2 rounded-md text-sm font-medium w-full">
                    Sign In
                </button>
            </div>
        </div>
    </div>
</nav>

<script>
const btn = document.getElementById('mobile-menu-button');
const menu = document.getElementById('mobile-menu');
const openIcon = document.getElementById('open-icon');
const closeIcon = document.getElementById('close-icon');

btn.addEventListener('click', () => {
    menu.classList.toggle('hidden');
    openIcon.classList.toggle('hidden');
    closeIcon.classList.toggle('hidden');
});
</script>