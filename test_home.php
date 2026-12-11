<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$all = \App\Models\Post::with(['category', 'user'])
    ->where('status', 'published')
    ->orderBy('published_at', 'desc')
    ->get();

echo "Total published posts: " . $all->count() . "\n";
echo "First post title: " . $all->first()->title . "\n";
echo "First post category: " . $all->first()->category->name . "\n";
echo "First post user: " . $all->first()->user->name . "\n";
