<?php
/* Template Name: Edit Project */

get_header();

// Retrieve project ID safely.
$project_id      = intval($_GET['project_id'] ?? 0);
$post_to_edit    = get_post($project_id);
$current_user_id = get_current_user_id();

// Authorization: only logged-in author can edit.
$authorized = (
    $post_to_edit &&
    is_user_logged_in() &&
    (int) $post_to_edit->post_author === $current_user_id
);

?>

<main class="max-w-3xl mx-auto py-10">

<?php if ($authorized) : ?>

    <?php
    // Fetch meta values.
    $budget = get_post_meta($project_id, 'project_budget', true);
    $hours  = get_post_meta($project_id, 'project_hours', true);
    ?>

    <!-- Title -->
    <h1 class="text-3xl font-bold mb-8">
        Edit Project: <?php echo esc_html($post_to_edit->post_title); ?>
    </h1>

    <!-- UPDATE FORM -->
    <div class="bg-white shadow rounded-xl p-8 mb-12 border border-gray-200">
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="space-y-6">

            <?php wp_nonce_field('project_update_form'); ?>

            <input type="hidden" name="action" value="update_existing_project">
            <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
            <input type="hidden" name="_wp_http_referer"
                value="<?php echo esc_url(get_permalink()) . '?project_id=' . $project_id; ?>">

            <!-- Title -->
            <div>
                <label class="block text-sm font-medium mb-1" for="project_title">Project Title</label>
                <input
                    id="project_title"
                    type="text"
                    name="project_title"
                    value="<?php echo esc_attr($post_to_edit->post_title); ?>"
                    required
                    class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-300"
                >
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium mb-1" for="project_content">Project Description</label>
                <textarea
                    id="project_content"
                    name="project_content"
                    rows="6"
                    required
                    class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-300"
                ><?php echo esc_textarea($post_to_edit->post_content); ?></textarea>
            </div>

            <!-- Budget -->
            <div>
                <label class="block text-sm font-medium mb-1" for="project_budget">Budget (₹)</label>
                <input
                    id="project_budget"
                    type="number"
                    min="1"
                    name="project_budget"
                    value="<?php echo esc_attr($budget); ?>"
                    required
                    class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-300"
                >
            </div>

            <!-- Hours -->
            <div>
                <label class="block text-sm font-medium mb-1" for="project_hours">Total Hours Spent</label>
                <input
                    id="project_hours"
                    type="number"
                    min="1"
                    name="project_hours"
                    value="<?php echo esc_attr($hours); ?>"
                    required
                    class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-300"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700"
            >
                Save Changes
            </button>
        </form>
    </div>

    <!-- DELETE FORM -->
    <div class="bg-red-50 border border-red-200 rounded-xl p-8">
        <form
            method="post"
            action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
            onsubmit="return confirm('Are you sure you want to permanently delete this project?');"
            class="space-y-4"
        >

            <?php wp_nonce_field('project_delete_action'); ?>

            <input type="hidden" name="action" value="delete_existing_project">
            <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">

            <button
                type="submit"
                class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700"
            >
                Delete Project
            </button>
        </form>
    </div>

<?php else : ?>

    <!-- Unauthorized / Not Found -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 text-center">
        <p class="text-lg font-medium">
            Error: You are not authorized to view or edit this project, or the project does not exist.
        </p>
    </div>

<?php endif; ?>

</main>

<?php get_footer(); ?>
