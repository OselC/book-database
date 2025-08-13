<?php
namespace Database\Seeders;


require __DIR__ . '/../../vendor/autoload.php';

$app = require_once __DIR__ . '/../../bootstrap/app.php';

$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// $books = DB::table('books')->select('title')->get();

// $books = DB::table('books')->orderBy('created_at', 'desc')->get();

// $books = DB::table('books')->where('author', 'JK Rowling')->orderBy('created_at')->get();

   $books = DB::table('books')->limit(5)->get();

foreach($books as $b){
    echo "Title: {$b->title}, Author: {$b->author}, Publisher: {$b->publisher}, Year: {$b->year}\n";
}

