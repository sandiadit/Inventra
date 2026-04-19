<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$compiler = app('blade.compiler');
try {
    $code = $compiler->compileString(file_get_contents('resources/views/barang/index.blade.php'));
    echo "barang/index.blade.php compiled successfully.\n";
    
    // Save to temp to evaluate
    file_put_contents('storage/framework/views/test_app.php', $code);
    try {
        // use php lint
        exec("php -l storage/framework/views/test_app.php 2>&1", $output, $return_var);
        echo implode("\n", $output);
    } catch (\Throwable $e) {}
    
} catch (\Throwable $e) {
    echo "Error compiling app.blade.php:\n";
    echo $e->getMessage() . "\n";
}
