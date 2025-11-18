<?php
// Get the requested page from the URL, default to 'home'
 $page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Define the path to the pages directory
 $pages_path = __DIR__ . '/pages/';

// Construct the full file path
 $file_path = $pages_path . $page . '.php';

// Include the header
include 'header.php';

// Security: Only allow known pages
 $allowed_pages = ['home', 'basics', 'strings_arrays', 'functions'];

if (in_array($page, $allowed_pages) && file_exists($file_path)) {
    // Include the requested page content
    include $file_path;
} else {
    // Include a 404 or error page if not found
    include $pages_path . 'home.php';
}

// Include the footer
include 'footer.php';
?>