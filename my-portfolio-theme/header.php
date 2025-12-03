<!DOCTYPE html>
<html lang="<?php language_attributes(); ?>">
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <title><?php bloginfo('name'); ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="description" content="" />
  <link rel="icon" href="favicon.png">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?> >

<!-- Elegant Navbar Wrapper -->
<header class="bg-white/70 backdrop-blur-xl shadow-lg border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <!-- Branding -->
        <a href="<?php echo home_url(); ?>" class="text-2xl font-bold text-indigo-700 tracking-tight">
            <?php bloginfo('name'); ?>
        </a>

        <!-- Menu -->
        <nav class="hidden md:block">
            <?php
                wp_nav_menu(array(
                    'theme_location' => 'main-menu',
                    'container' => false,
                    'menu_class' => 'flex space-x-8 text-lg font-medium',
                    'link_before' => '<span class="text-gray-700 hover:text-indigo-600 transition-colors">',
                    'link_after'  => '</span>',
                ));
            ?>
        </nav>

        <!-- Mobile Menu Button -->
        <button id="mobileMenuBtn" class="md:hidden text-gray-700 focus:outline-none">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="md:hidden hidden px-6 pb-4">
        <?php
            wp_nav_menu(array(
                'theme_location' => 'main-menu',
                'container' => false,
                'menu_class' => 'flex flex-col space-y-4 text-lg font-medium',
                'link_before' => '<span class="text-gray-700 hover:text-indigo-600 transition-colors">',
                'link_after'  => '</span>',
            ));
        ?>
    </div>
</header>

<script>
document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('hidden');
});
</script>
