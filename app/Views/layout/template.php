<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'My App' ?></title>
    <link rel="stylesheet" href="/output.css">
</head>
<body class="bg-gray-900 text-gray-100 dark">
    <?= $this->include('layout/nav') ?>

    <main class="min-h-screen">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('layout/footer') ?>

    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.toggle('hidden');
                mobileMenuButton.setAttribute('aria-expanded', String(!isHidden));

                const openIcon = mobileMenuButton.querySelector('.open-icon');
                const closeIcon = mobileMenuButton.querySelector('.close-icon');
                if (openIcon && closeIcon) {
                    openIcon.classList.toggle('hidden');
                    closeIcon.classList.toggle('hidden');
                }
            });
        }
    </script>
</body>
</html>