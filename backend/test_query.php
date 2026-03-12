<?php
require __DIR__."/vendor/autoload.php";
$app = require_once __DIR__."/bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
try {
    $q = App\Models\Question::with("user")->withCount("responses")->latest()->paginate(10);
    echo "OK\n";
} catch (\Throwable $e) {
    echo $e->getMessage() . "\n";
}
