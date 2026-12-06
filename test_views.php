<?php
/**
 * Test rendering of key views through index.php
 */

$testRoutes = [
    ['GET', '/', 'Homepage'],
    ['GET', '/katalog', 'Catalog'],
    ['GET', '/buku/filosofi-teras', 'Product Detail'],
    ['GET', '/login', 'Login Page'],
    ['GET', '/register', 'Register Page'],
    ['GET', '/promo', 'Promo Page'],
    ['GET', '/blog', 'Blog Page'],
];

echo "--- TESTING VIEW RENDERING VIA ROUTER ---\n";
foreach ($testRoutes as [$method, $uri, $label]) {
    $_SERVER['REQUEST_METHOD'] = $method;
    $_SERVER['REQUEST_URI'] = $uri;
    
    ob_start();
    try {
        require __DIR__ . '/public/index.php';
        $output = ob_get_clean();
        $hasTitle = strpos($output, 'MENEMACA') !== false;
        if ($hasTitle && strlen($output) > 500) {
            echo " [PASS] $label ($uri) - Rendered " . strlen($output) . " bytes\n";
        } else {
            echo " [WARN] $label ($uri) - Incomplete output (" . strlen($output) . " bytes)\n";
        }
    } catch (\Throwable $e) {
        ob_end_clean();
        echo " [FAIL] $label ($uri) - Exception: " . $e->getMessage() . "\n";
    }
}

echo "View rendering test completed!\n";
