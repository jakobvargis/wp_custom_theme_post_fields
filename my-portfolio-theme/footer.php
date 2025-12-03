<footer class="bg-gray-900 text-gray-300 py-12 mt-16">

    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10">

        <!-- Branding -->
        <div>
            <h2 class="text-2xl font-bold text-white mb-4"><?php bloginfo('name'); ?></h2>
            <p class="text-gray-400 leading-relaxed">
                Crafting meaningful digital experiences with precision, clarity, and elegance.
            </p>
        </div>

        <!-- Quick Links -->
        <div>
            <h3 class="text-xl text-white font-semibold mb-4">Quick Links</h3>
            <ul class="space-y-3">
                <li><a href="<?php echo home_url(); ?>" class="hover:text-white transition-colors">Home</a></li>
                <li><a href="#" class="hover:text-white transition-colors">Portfolio</a></li>
                <li><a href="#" class="hover:text-white transition-colors">Projects</a></li>
                <li><a href="#" class="hover:text-white transition-colors">Contact</a></li>
            </ul>
        </div>

        <!-- Social -->
        <div>
            <h3 class="text-xl text-white font-semibold mb-4">Connect</h3>
            <div class="flex space-x-6">
                <a href="#" class="hover:text-white transition-colors">Instagram</a>
                <a href="#" class="hover:text-white transition-colors">LinkedIn</a>
                <a href="#" class="hover:text-white transition-colors">GitHub</a>
            </div>
        </div>

    </div>

    <!-- Divider -->
    <div class="border-t border-gray-700 mt-10 pt-6 text-center text-gray-500 text-sm">
        © <?php echo date('Y'); ?> <?php bloginfo('name'); ?> — Jacob Varghese, All Rights Reserved.
    </div>

</footer>

<?php
wp_footer();
?>
</body>
</html>
