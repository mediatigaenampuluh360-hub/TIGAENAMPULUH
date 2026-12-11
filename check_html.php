<?php
$html = file_get_contents('http://127.0.0.1:8000/');
if (strpos($html, 'politik baru') !== false) {
    echo "FOUND: 'politik baru' is in the homepage HTML!\n";
} else {
    echo "NOT FOUND: 'politik baru' is NOT in the homepage HTML!\n";
    preg_match_all('/<a[^>]*>(.*?)<\/a>/s', $html, $matches);
    echo "Found titles/links:\n";
    $cleaned = array_map('trim', array_map('strip_tags', $matches[1]));
    print_r(array_filter(array_slice($cleaned, 0, 40)));
}
