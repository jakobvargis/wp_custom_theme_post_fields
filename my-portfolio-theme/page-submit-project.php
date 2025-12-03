<?php 
/* Template Name: Submit Project */ 
get_header(); 
?>

<main class="max-w-3xl mx-auto px-6 py-10">

    <h1 class="text-3xl font-semibold mb-8 text-gray-900">Submit a New Project</h1>

    <?php if ( is_user_logged_in() ) : ?>

        <form 
            method="post" 
            action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" 
            class="space-y-6 bg-white p-8 rounded-xl shadow-md border border-gray-200"
        >

            <?php wp_nonce_field( 'new_project_submission' ); ?>

            <input type="hidden" name="action" value="submit_new_project_form">
            <input type="hidden" name="_wp_http_referer" value="<?php echo esc_url( get_permalink() ); ?>">

            <!-- Project Title -->
            <div>
                <label for="project_title" class="block text-sm font-medium text-gray-700 mb-1">
                    Project Title
                </label>
                <input 
                    type="text" 
                    id="project_title" 
                    name="project_title" 
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <!-- Project Description -->
            <div>
                <label for="project_content" class="block text-sm font-medium text-gray-700 mb-1">
                    Project Description
                </label>
                <textarea 
                    id="project_content" 
                    name="project_content" 
                    rows="6" 
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                ></textarea>
            </div>

            <!-- Project Budget -->
            <div>
                <label for="project_budget" class="block text-sm font-medium text-gray-700 mb-1">
                    Budget (₹)
                </label>
                <input 
                    type="number" 
                    id="project_budget" 
                    name="project_budget" 
                    min="1" 
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <!-- Hours Spent -->
            <div>
                <label for="project_hours" class="block text-sm font-medium text-gray-700 mb-1">
                    Total Hours Spent
                </label>
                <input 
                    type="number" 
                    id="project_hours" 
                    name="project_hours" 
                    min="1" 
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <!-- Submit Button -->
            <div>
                <button 
                    type="submit"
                    class="w-full bg-blue-600 text-white font-medium py-3 rounded-lg hover:bg-blue-700 transition"
                >
                    Submit Project
                </button>
            </div>

        </form>

    <?php else : ?>

        <p class="text-gray-700 mt-6">
            You must be logged in to submit a project. Please log in.
        </p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>
