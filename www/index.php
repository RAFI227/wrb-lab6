<?php
require 'vendor/autoload.php';
use App\ElasticExample;
 
$elastic = new ElasticExample();
$elastic->deleteIndex('books');
 
$books = [
    ['id' => 1, 'title' => '1984',                  'author' => 'George Orwell',        'year' => 1949, 'available' => true,  'format' => 'print'],
    ['id' => 2, 'title' => 'The Great Gatsby',       'author' => 'F. Scott Fitzgerald', 'year' => 1925, 'available' => true,  'format' => 'ebook'],
    ['id' => 3, 'title' => 'To Kill a Mockingbird',  'author' => 'Harper Lee',           'year' => 1960, 'available' => false, 'format' => 'print'],
];
 
echo "<h2>📚 Индексация</h2><ul>";
foreach ($books as $b) {
    $elastic->indexDocument('books', $b['id'], $b);
    echo "<li>✅ {$b['title']}</li>";
}
echo "</ul>";
 
sleep(1);
 
echo "<h2>🔍 Поиск: Great</h2><ul>";
$results = $elastic->search('books', 'Great');
foreach ($results['hits']['hits'] as $hit) {
    $book = $hit['_source'];
    $format = $book['format'] === 'ebook' ? '📱 Электронная' : '📖 Бумажная';
    echo "<li><b>{$book['title']}</b> — {$book['author']} ({$book['year']}) | {$format}</li>";
}
echo "</ul>";
 
echo "<p>✅ Elasticsearch работает!</p>";
echo "<p><a href='form.html'>📋 Перейти к форме</a></p>";

