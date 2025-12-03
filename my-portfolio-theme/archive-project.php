<?php get_header(); ?>

<main class="max-w-5xl mx-auto px-6 py-10">

    <h1 class="text-3xl font-semibold mb-10 text-gray-900">All Portfolio Projects</h1>

    <?php 
    if ( have_posts() ) : 
        while ( have_posts() ) : the_post();

            // Get custom field data
            $budget_string = get_post_meta( get_the_ID(), 'project_budget', true );
            $hours_string  = get_post_meta( get_the_ID(), 'project_hours', true );
            $client_id     = get_post_meta( get_the_ID(), 'client_id', true );

            // Sanitize and convert
            $budget = intval( $budget_string );
            $hours  = intval( $hours_string );
            $cost_per_hour = 0;

            // Dynamic calculation
            if ( $budget > 0 && $hours > 0 ) {
                $cost_per_hour = $budget / $hours;
            }

            // Retrieve client name
            $client_name = 'N/A';
            if ( $client_id ) {
                $client_post = get_post( $client_id );
                if ( $client_post && $client_post->post_status === 'publish' ) {
                    $client_name = esc_html( $client_post->post_title );
                }
            }
    ?>

        <article 
            id="post-<?php the_ID(); ?>" 
            <?php post_class("bg-white border border-gray-200 p-6 rounded-xl shadow-sm mb-8 hover:shadow-md transition"); ?>
        >
            <h2 class="text-2xl font-semibold mb-4">
                <a 
                    href="<?php the_permalink(); ?>" 
                    class="text-blue-600 hover:text-blue-800"
                >
                    <?php the_title(); ?>
                </a>
            </h2>

            <div class="space-y-1 text-gray-700 mb-4">
                <p><span class="font-medium">Client:</span> <?php echo $client_name; ?></p>
                <p><span class="font-medium">Budget:</span> ₹<?php echo number_format( $budget, 2 ); ?></p>
                <p><span class="font-medium">Hours Spent:</span> <?php echo $hours; ?></p>

                <?php if ( $cost_per_hour > 0 ) : ?>
                    <p>
                        <span class="font-medium">Calculated Cost/Hour:</span> 
                        ₹<?php echo number_format( $cost_per_hour, 2 ); ?>
                    </p>
                <?php endif; ?>
            </div>

            <div class="text-gray-600 mb-5">
                <?php the_excerpt(); ?>
            </div>

            <a 
                href="<?php the_permalink(); ?>" 
                class="inline-block bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition"
            >
                View Details
            </a>
        </article>

    <?php 
        endwhile;
    else :
    ?>

        <p class="text-gray-700 text-lg">No projects found.</p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>
