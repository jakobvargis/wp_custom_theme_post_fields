<!-- The fallback template for all pages. This contains the WordPress Loop, the most critical piece of code. -->
<?php
get_header();
?>

<main>

<?php
if(have_posts()) {
    while(have_posts()) {
        the_post(); 

        echo '<div class="min-h-screen flex items-center justify-center px-6 py-16 bg-gradient-to-br from-indigo-50 via-white to-purple-50">';
            echo '<div class="max-w-4xl mx-auto text-center p-10 rounded-3xl shadow-xl border border-indigo-100 bg-white/70 backdrop-blur-sm">';

                // FEATURED IMAGE BLOCK
                if ( has_post_thumbnail() ) {
                    echo '
                    <div class="w-full max-w-4xl mx-auto mb-10">
                        <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-gray-200">
                            ' . get_the_post_thumbnail( get_the_ID(), 'full', [
                                'class' => 'w-full h-auto object-cover transform transition-all duration-700 hover:scale-105'
                            ]) . '
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                        </div>
                    </div>
                    ';
                }

                the_title(
                    '<h1 class="text-5xl md:text-6xl font-extrabold mb-8 text-indigo-900 drop-shadow-sm tracking-tight">',
                    '</h1>'
                ); 

                echo '
                <div class="mx-auto max-w-4xl 
                    bg-gradient-to-br from-white via-indigo-50/70 to-purple-50/70 
                    p-12 rounded-3xl shadow-2xl border border-indigo-200/60
                    backdrop-blur-xl transition-all duration-500 
                    hover:shadow-[0_0_40px_rgba(99,102,241,0.35)] hover:scale-[1.02]">

                    <div class="prose prose-xl prose-indigo text-gray-900 leading-relaxed
                        drop-shadow-sm tracking-wide">
                ';

                the_content();


                echo '</div>';

            echo '</div>';
        echo '</div>';
    } 
} else {
    echo "<p class='text-center text-gray-600 text-xl py-20'>No contents found.</p>";
}
?>

</main>

<?php
get_footer();
?>
