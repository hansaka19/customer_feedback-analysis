<?php
// Project root config shim for admin pages that expect ../config.php
// This central file forwards to the real config and functions located in public/includes.
// It avoids changing many admin files that reference ../config.php.

// Path to public includes
$publicIncludes = __DIR__ . '/public/includes';

if (file_exists($publicIncludes . '/config.php')) {
    require_once $publicIncludes . '/config.php';
}

if (file_exists($publicIncludes . '/functions.php')) {
    require_once $publicIncludes . '/functions.php';
}

?>
