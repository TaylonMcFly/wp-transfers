<?php
/**
 * Template Name: Route Page Template
 * Description: A custom template for route pages with hidden H1/H2 titles in frontend
 */

get_header();

// Get the current post
$post = get_post();

// Check if the post exists and has content
if ($post && !empty($post->post_content)) {
    // Get the post content
    $content = apply_filters('the_content', $post->post_content);
    
    // Remove H1 and H2 tags from frontend output while preserving for SEO using CSS clip technique
    $content = preg_replace('/<h1([^>]*)>(.*?)<\/h1>/i', '<h1$1 class="screen-reader-text" style="position: absolute !important; clip: rect(1px, 1px, 1px, 1px); height: 1px !important; width: 1px !important; overflow: hidden !important; display: block !important;">$2</h1>', $content);
    $content = preg_replace('/<h2([^>]*)>(.*?)<\/h2>/i', '<h2$1 class="screen-reader-text" style="position: absolute !important; clip: rect(1px, 1px, 1px, 1px); height: 1px !important; width: 1px !important; overflow: hidden !important; display: block !important;">$2</h2>', $content);
    
    echo $content;
} else {
    echo '<div class="ttu-no-content">' . __('No content found for this page.', 'taylon-transfer-ultimate') . '</div>';
}

get_footer();
?>