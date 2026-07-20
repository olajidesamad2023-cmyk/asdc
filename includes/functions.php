<?php
/** Escape output for safe HTML display */
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/** Turn a comma-separated tag string into an array, trimmed and filtered */
function tags_to_array($tagString) {
    if (!$tagString) return [];
    return array_filter(array_map('trim', explode(',', $tagString)));
}

/** Build a URL to an asset or page relative to the site root */
function asset($path) {
    return rtrim(SITE_URL, '/') . '/' . ltrim($path, '/');
}

/** Simple slugify helper, used when admin forms don't supply a slug */
function slugify($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

/** Truncate text to a number of words, adding an ellipsis if cut short */
function excerpt_words($text, $limit = 20) {
    $words = preg_split('/\s+/', strip_tags($text));
    if (count($words) <= $limit) return $text;
    return implode(' ', array_slice($words, 0, $limit)) . '…';
}

/** Format a MySQL datetime nicely */
function format_date($datetime, $format = 'M j, Y') {
    if (!$datetime) return '';
    return date($format, strtotime($datetime));
}
