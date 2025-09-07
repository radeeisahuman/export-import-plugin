<?php
/*
Plugin Name: Export Import Tool for Posts and Users
Description: A tool for importing and exporting posts and users
Version: 1.0.0
Author: Radee Al Mahmood
License: GPL2
 */

function export_menu(){
	add_menu_page(
		'Export Page',
		'Export Posts or Users',
		'manage_options',
		'export_users_or_posts',
		'show_export_page',
		'dashicons-download',
		4
	);
}
add_action('admin_menu','export_menu');

function show_export_page(){
	$post_types = get_post_types();
?>
	<form action='' method='POST'>
		<select name='post_types' id='post_types'>
		<?php foreach($post_types as $post_type): ?>	
		<option value="<?php echo $post_type ?>"><?php echo strtoupper($post_type); ?></option>
		<?php endforeach; ?>
		</select>
		<input type='submit' value='Run Export' name='export_posts'>
	</form>
<?php
}

function maybe_export_data(){
	if(isset($_POST) && isset($_POST['export_posts'])):
		run_export_posts();
	endif;
}
add_action('admin_init', 'maybe_export_data');

function run_export_posts(){
	$args = [
		'numberposts' => -1,
		'post_status' => 'publish'
	];

	$posts = get_posts($args);

	$filename = 'posts-' . date('Y-m-d') . '.csv';

	header('Content-Description: File Transfer');
	header('Content-Type: text/csv');
	header('Content-Disposition: attachment; filename="' . $filename . '"');
	header('Pragma: no-cache');
	header('Expires: 0');

	$output = fopen('php://output', 'w');
	fputcsv($output, ['post_id', 'post_title']);

	foreach($posts as $post):
		fputcsv($output, [$post->ID, $post->post_title]);
	endforeach;

	fclose($output);
	exit;
}
