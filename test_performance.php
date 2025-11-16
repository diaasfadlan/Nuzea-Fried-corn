<?php

ini_set('max_execution_time', 300); // Increase execution time to 5 minutes to prevent timeout

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Testing performance without database queries...\n";

echo "Testing middleware...\n";

$start = microtime(true);
// Simulate middleware check
$adminMiddleware = new App\Http\Middleware\AdminMiddleware();
$request = Illuminate\Http\Request::create('/admin/dashboard', 'GET');
$next = function ($req) { return response('OK'); };
try {
    $response = $adminMiddleware->handle($request, $next);
} catch (Exception $e) {
    // Expected redirect
}
$end = microtime(true);
echo 'AdminMiddleware check time: ' . ($end - $start) . " seconds\n";

echo "Testing route resolution...\n";

$start = microtime(true);
$router = app('router');
$route = $router->getRoutes()->getByName('landing');
$end = microtime(true);
echo 'Route resolution time: ' . ($end - $start) . " seconds\n";

echo "Performance test completed.\n";
