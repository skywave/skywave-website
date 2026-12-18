<?php
/**
 * /quote: the one address for "Request a quote" (product pages, blog posts, emails).
 * Until the quote form is built (task 3.x), it opens WhatsApp with the message already typed.
 * ?product=<slug> names the product; ?post=<slug> names the blog post the reader came from.
 */
require_once __DIR__ . '/app/lib/products.php';
require_once __DIR__ . '/app/lib/blog.php';

$msg = 'Hello Skywave, I would like a quote';
$product = sw_product(strtolower((string) ($_GET['product'] ?? '')));
$post = sw_blog_post(strtolower((string) ($_GET['post'] ?? '')));
if ($product) {
    $msg .= ' for the ' . $product['brand_name'] . ' ' . $product['name'] . '.';
} elseif ($post) {
    $msg .= '. I read your article "' . $post['title'] . '".';
} else {
    $msg .= '.';
}
header('Location: https://wa.me/260765651728?text=' . rawurlencode($msg), true, 302);
