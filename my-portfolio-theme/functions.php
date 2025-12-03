<?php
    // Register Navigation Menus     
    function my_portfolio_menus() {
        register_nav_menus(array(
            'main-menu' => __('Main Menu'),
        ));
    }
    add_action('init', 'my_portfolio_menus');


    // To ensure your styles are loaded correctly and safely, you must enqueue them
    function my_portfolio_scripts() {
        // wp_enqueue_style() links to your style sheet, here style.css
        wp_enqueue_style('my-style', get_stylesheet_uri());
        // Add external Tailwind CSS for simple, clean styling. False makes it load in <head>
        // wp_enqueue_script() load the tailwind css as cdn is js
        wp_enqueue_script('tailwind-cdn', 'https://cdn.tailwindcss.com', [], null, false);
    }
    add_action('wp_enqueue_scripts', 'my_portfolio_scripts');

    // Register a custom post type CPT named 'project'
    function my_portfolio_project_cpt() {
        $labels = array(
            'name' => 'Projects',
            'singular_name' => 'Project',
            'menu_name' => 'Projects',
            'name_admin_bar' => 'Project',
            'add_new' => 'Add New Project',
            'add_new_item' => 'Add New Project',
            'edit_item' => 'Edit Project',
            'all_items' => 'All Projects',
        );
        
        $args = array(
            'labels' => $labels,
            'public' => true,
            'menu_position' => 5,
            'has_archive' => true,
            'rewrite' => array('slug' => 'project'),
            'menu_icon' => 'dashicons-hammer',
            'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'show_in_rest' => true,
        );
        
        register_post_type('project', $args);
    }
    add_action('init', 'my_portfolio_project_cpt');


    // Register a custom post type CPT named 'Client'
    function my_portfolio_client_cpt() {
            $labels = array(
            'name' => 'Clients',
            'singular_name' => 'Client',
            'menu_name' => 'Clients',
            'name_admin_bar' => 'Client',
            'add_new' => 'Add New Client',
            'add_new_item' => 'Add New Client',
            'edit_item' => 'Edit Client',
            'all_items' => 'All Clients',
        );
        
        $args = array(
            'labels' => $labels,
            'public' => true,
            'has_archive' => true,
            'menu_position' => 6,
            'menu_icon' => 'dashicons-groups',
            'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'show_in_rest' => true,
        );
        
        register_post_type('client', $args);
    }
    add_action('init', 'my_portfolio_client_cpt');    
    
    // Create meta box (container) to show custom fields
    function portfolio_custom_add_meta_box() {
        add_meta_box(
            'portfolio_project_details',
            'Project Metrics & Client Connection',
            'portfolio_render_meta_box', // we are calling the function to render html to show fields
            'project',
            'normal',
            'high',
        );
    }
    add_action('add_meta_boxes', 'portfolio_custom_add_meta_box');

    // Render the fields
    function portfolio_render_meta_box($post) {
        // The same names should be used in the save post part too (see line: 139)
        wp_nonce_field('portfolio_meta_box_save', 'portfolio_meta_box_nonce');
        
        // Get current values from database (post id, meta key, single value)
        $budget = get_post_meta($post->ID, 'project_budget', true);  
        $hours = get_post_meta($post->ID, 'project_hours', true);
        $client_id = get_post_meta($post->ID, 'client_id', true);
        
        // Query all clients posts for listing all client names in dropdown
        $clients = get_posts( array(
            'post_type' => 'client',
            'post_status' => 'publish',
            'numberposts' => -1, // Get all the posts
            'orderby' => 'title',
            'order' => 'ASC',
            ) 
        );
        
        // Render the client selection dropdown
        echo '<p><label for="client_id">Connected Client: </label>';
        echo '<select name="client_id" id="client_id" style="width: 35%;">';
        echo '<option value="">-- Select Client --</option>';
        
        foreach($clients as $client) {
            // Use selected() to automatically mark the current client as selected
            echo '<option value="' . esc_attr($client->ID) . '" ' . selected($client_id, $client->ID, false) . '>';
            echo esc_html($client->post_title);
            echo '</option>';
        }
        
        echo '</select></p>';
        
        // RENDER: Budget Field (Numeric Input)
        echo '<p><label for="project_budget">Project Budget (₹): </label>';
        // esc_attr() sanitizes output to be safe for HTML attributes
        echo '<input type="number" id="project_budget" name="project_budget" value="' . esc_attr($budget) . '">';
        echo '</p>';

        // RENDER: Hours Field (Numeric Input)
        echo '<p><label for="project_hours">Total Hours Spent:</label>';
        echo '<input type="number" id="project_hours" name="project_hours" value="' . esc_attr($hours) . '">';
        echo '</p>';
    }


    // Save the data securely when the post is saved/updated
    function portfolio_save_custom_meta_box_data( $post_id ) {
        // Check Nonce validity (verifies the form request is legitimate
        if( !isset($_POST['portfolio_meta_box_nonce']) || !wp_verify_nonce($_POST['portfolio_meta_box_nonce'], 'portfolio_meta_box_save') ) {
            return; // Nonce failed, so stop execution
        }
        
        // Check User Permissions (ensure current user (logged in user) can edit this post)
        if(!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        // Prevent custom save function given above from running savng if autosave is running
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        // Use specific sanitization functions for each data type before saving
        // Sanitize project budget custom field as integer
        if(isset($_POST['project_budget'])) {
            $new_budget = intval($_POST['project_budget']);
            update_post_meta($post_id, 'project_budget', $new_budget);
        }
           
        // Sanitize project hours custom field as integer
        if(isset($_POST['project_hours'])) {
            $new_hours = intval($_POST['project_hours']);
            update_post_meta($post_id, 'project_hours', $new_hours);
        }
           
        // Client ID (Relational): Sanitize as integer (Post ID) and save
        if(isset($_POST['client_id'])) {
            $new_client_id = intval($_POST['client_id']);
            update_post_meta($post_id, 'client_id', $new_client_id);
        }
    }
    // Hook: save_post is used to intercept post saving/updating
    add_action('save_post_project', 'portfolio_save_custom_meta_box_data');


    // From this part onwards is for frontend form submission to accept data into Custom Post Project

    function handle_project_submission() {

        // 1. SECURITY: Check nonce & login
        $referrer = isset($_POST['_wp_http_referer']) 
            ? esc_url_raw($_POST['_wp_http_referer']) 
            : home_url('/');

        if ( ! is_user_logged_in() ||
             ! isset($_POST['_wpnonce']) ||
             ! wp_verify_nonce($_POST['_wpnonce'], 'new_project_submission') ) {

            wp_die(
                'Security check failed. Invalid token or unauthorized access.',
                'Invalid Security Token',
                array('response' => 403)
            );
        }

        // 2. SANITIZE INPUTS
        $title   = sanitize_text_field($_POST['project_title']);
        $content = sanitize_textarea_field($_POST['project_content']);
        $budget  = intval($_POST['project_budget']);
        $hours   = intval($_POST['project_hours']); 

        // VALIDATION
        if ( empty($title) || empty($content) || $budget <= 0 || $hours <= 0 ) {
            wp_safe_redirect($referrer . '?submission=error&reason=data_missing');
            exit;
        }

        // 3. CREATE THE PROJECT POST
        $post_id = wp_insert_post(array(
            'post_title'   => $title,
            'post_content' => $content,
            'post_type'    => 'project',
            'post_status'  => 'pending',
            'post_author'  => get_current_user_id(),
        ));

        if (!is_wp_error($post_id)) {

            // 4. SAVE CUSTOM META
            update_post_meta($post_id, 'project_budget', $budget);
            update_post_meta($post_id, 'project_hours', $hours);

            // 5. SUCCESS REDIRECT
            wp_safe_redirect($referrer . '?submission=success');
            exit;
        }

        // FAIL REDIRECT
        wp_safe_redirect($referrer . '?submission=error&reason=db_error');
        exit;
    }

    add_action('admin_post_submit_new_project_form', 'handle_project_submission');
    add_action('admin_post_nopriv_submit_new_project_form', 'handle_project_submission');


    // Update and Delete
    /* ---------------------------------
       UPDATE HANDLER
    ----------------------------------*/
    function handle_project_update() {

        $referrer = $_POST['_wp_http_referer'] ?? home_url('/');
        $post_id  = intval( $_POST['project_id'] ?? 0 );
        $post_to_edit = get_post( $post_id );
        $current_user_id = get_current_user_id();

        // 1. Nonce + Login Check
        if (
            ! is_user_logged_in() ||
            ! isset( $_POST['_wpnonce'] ) ||
            ! wp_verify_nonce( $_POST['_wpnonce'], 'project_update_form' )
        ) {
            wp_die(
                'Security check failed. Invalid token or unauthorized access.',
                'Invalid Security Token',
                array( 'response' => 403 )
            );
        }

        // 2. Authorization Check
        if (
            ! $post_to_edit ||
            $post_to_edit->post_type !== 'project' ||
            (int) $post_to_edit->post_author !== $current_user_id
        ) {
            wp_safe_redirect( $referrer . '&update=error&reason=unauthorized' );
            exit;
        }

        // 3. Sanitize Inputs
        $title   = sanitize_text_field( $_POST['project_title'] );
        $content = sanitize_textarea_field( $_POST['project_content'] );
        $budget  = intval( $_POST['project_budget'] );
        $hours   = intval( $_POST['project_hours'] );

        // 4. Update Post
        $post_data = array(
            'ID'           => $post_id,
            'post_title'   => $title,
            'post_content' => $content,
            'post_status'  => 'pending',   // Your desired behaviour
        );

        $updated_id = wp_update_post( $post_data );

        if ( ! is_wp_error( $updated_id ) ) {

            // 5. Update Meta
            update_post_meta( $post_id, 'project_budget', $budget );
            update_post_meta( $post_id, 'project_hours', $hours );

            wp_safe_redirect( $referrer . '&update=success' );
            exit;
        }

        wp_safe_redirect( $referrer . '&update=error&reason=db_error' );
        exit;
    }

    add_action( 'admin_post_update_existing_project', 'handle_project_update' );
    add_action( 'admin_post_nopriv_update_existing_project', 'handle_project_update' ); // KEEP ONLY IF YOU WANT NON-LOGGED USERS TO ATTEMPT THIS (NOT RECOMMENDED)


/* ---------------------------------
   DELETE HANDLER
----------------------------------*/
function handle_project_delete() {

    $post_id = intval( $_POST['project_id'] ?? 0 );
    $post_to_delete = get_post( $post_id );
    $current_user_id = get_current_user_id();

    // 1. Nonce + Login Check
    if (
        ! is_user_logged_in() ||
        ! isset( $_POST['_wpnonce'] ) ||
        ! wp_verify_nonce( $_POST['_wpnonce'], 'project_delete_action' )
    ) {
        wp_die(
            'Security check failed. Invalid token or unauthorized access.',
            'Invalid Security Token',
            array( 'response' => 403 )
        );
    }

    // 2. Authorization
    if (
        ! $post_to_delete ||
        $post_to_delete->post_type !== 'project' ||
        (int) $post_to_delete->post_author !== $current_user_id
    ) {
        wp_safe_redirect( home_url('/projects/') . '?update=error&reason=unauthorized_delete' );
        exit;
    }

    // 3. Hard Delete
    $deleted = wp_delete_post( $post_id, true );

    if ( $deleted ) {
        wp_safe_redirect( home_url('/projects/') . '?update=delete_success' );
        exit;
    }

    wp_safe_redirect( home_url('/projects/') . '?update=error&reason=delete_failed' );
    exit;
}

add_action( 'admin_post_delete_existing_project', 'handle_project_delete' );
add_action( 'admin_post_nopriv_delete_existing_project', 'handle_project_delete' ); // Same warning as above


?>
