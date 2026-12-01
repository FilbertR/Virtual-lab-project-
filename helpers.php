<?php
declare(strict_types=1);

/** Escape text for safe HTML output. */
function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Read a GET parameter as a short slug (letters, digits, dashes only). */
function get_slug(string $key): string
{
    $v = $_GET[$key] ?? '';
    return is_string($v) && preg_match('/^[a-z0-9-]{1,60}$/', $v) ? $v : '';
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

function not_found(string $message = 'Page not found.'): never
{
    http_response_code(404);
    page_header('Not found');
    echo '<main id="main" class="container section narrow"><h1>Not found</h1><p>' . e($message) . '</p><p><a class="btn btn-primary" href="index.php">Go to the homepage</a></p></main>';
    page_footer();
    exit;
}
