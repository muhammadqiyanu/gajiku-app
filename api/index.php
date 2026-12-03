<?php

// Kembalikan prefix /api jika terpotong oleh Vercel Serverless Function
if (isset($_SERVER['REQUEST_URI']) && !str_starts_with($_SERVER['REQUEST_URI'], '/api') && $_SERVER['REQUEST_URI'] !== '/') {
    $_SERVER['REQUEST_URI'] = '/api' . $_SERVER['REQUEST_URI'];
}

require __DIR__ . '/../public/index.php';