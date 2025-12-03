<?php 
get_header(); 
?>

<main class="max-w-4xl mx-auto px-6 py-12">

    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

        <?php
        // Fetch custom fields
        $budget    = intval( get_post_meta( get_the_ID(), 'project_budget', true ) );
        $hours     = intval( get_post_meta( get_the_ID(), 'project_hours', true ) );
        $client_id = intval( get_post_meta( get_the_ID(), 'client_id', true ) );

        // Derived metric
        $cost_per_hour = ($budget && $hours) ? $budget / $hours : 0;

        // Client name
        $client_name = 'N/A';
        if ( $client_id ) {
            $client_post = get_post( $client_id );
            if ( $client_post && $client_post->post_status === 'publish' ) {
                $client_name = esc_html( $client_post->post_title );
            }
        }
        ?>

        <article class="project bg-gradient-to-br from-indigo-50 via-white to-purple-50 p-10 rounded-3xl shadow-md border border-indigo-100">

            <h1 class="project-title text-4xl font-bold text-indigo-900 mb-8 tracking-tight">
                <?php the_title(); ?>
            </h1>

            <section class="project-details mb-10">
                <h3 class="text-2xl font-semibold text-purple-700 mb-4">Metrics</h3>

                <ul class="space-y-3 text-gray-700 text-lg">
                    <li>
                        <span class="font-semibold text-indigo-700">Client:</span> 
                        <?php echo $client_name; ?>
                    </li>

                    <li>
                        <span class="font-semibold text-indigo-700">Budget:</span> 
                        ₹<?php echo number_format( $budget, 2 ); ?>
                    </li>

                    <li>
                        <span class="font-semibold text-indigo-700">Hours Spent:</span> 
                        <?php echo $hours; ?>
                    </li>

                    <?php if ( $cost_per_hour > 0 ) : ?>
                        <li>
                            <span class="font-semibold text-indigo-700">Cost Per Hour:</span> 
                            ₹<?php echo number_format( $cost_per_hour, 2 ); ?>
                        </li>
                    <?php endif; ?>
                </ul>
            </section>

            <section class="project-content">
                <h3 class="text-2xl font-semibold text-purple-700 mb-4">Description</h3>

                <div class="prose prose-lg text-gray-800 leading-relaxed bg-white/60 p-6 rounded-xl shadow-sm border border-gray-200">
                    <?php the_content(); ?>
                </div>
            </section>

            <!-- Edit Button -->
<div class="mt-10 text-center">
    <a 
        href="<?php echo site_url( '/edit-project/?project_id=' . get_the_ID() ); ?>"
        class="inline-block px-6 py-3 rounded-full 
               bg-indigo-600 text-white text-lg font-semibold 
               shadow-md hover:bg-indigo-700 hover:shadow-xl 
               transition-all duration-300">
        Edit Project
    </a>
</div>

            
        </article>

    <?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>
