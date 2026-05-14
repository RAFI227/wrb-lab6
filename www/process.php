<?php
require 'vendor/autoload.php';
use App\ElasticExample;
 
$elastic = new ElasticExample();
$action = $_POST['action'] ?? '';
 
if ($action === 'search') {
    $query = trim($_POST['query'] ?? '');
 
    echo "<h2>🔍 Результаты поиска: «{$query}»</h2>";
 
    if ($query === '') {
        echo "<p>❌ Введите название для поиска.</p>";
    } else {
        $results = $elastic->search('books', $query);
        $hits = $results['hits']['hits'] ?? [];
 
        if (empty($hits)) {
            echo "<p>Ничего не найдено.</p>";
        } else {
            echo "<ul>";
            foreach ($hits as $hit) {
                $book = $hit['_source'];
                $available = isset($book['available']) && $book['available'] ? '✅ В наличии' : '❌ Нет в наличии';
                $format = $book['format'] === 'ebook' ? '📱 Электронная' : '📖 Бумажная';
                echo "<li><b>{$book['title']}</b> — {$book['author']} ({$book['year']}) | {$available} | {$format}</li>";
            }
            echo "</ul>";
        }
    }
} elseif ($action === 'add') {
    $id     = (int)($_POST['id']     ?? 0);
    $title  = trim($_POST['title']  ?? '');
    $author = trim($_POST['author'] ?? '');
    $year   = (int)($_POST['year']   ?? 0);
    $available = isset($_POST['available']) ? true : false;
    $format = $_POST['format'] ?? 'print';
 
    if (!$id || $title === '' || $author === '' || !$year) {
        echo "<p>❌ Заполните все поля.</p>";
    } else {
        $data = [
            'id'        => $id,
            'title'     => $title,
            'author'    => $author,
            'year'      => $year,
            'available' => $available,
            'format'    => $format,
        ];
 
        $elastic->indexDocument('books', $id, $data);
 
        echo "<h2>✅ Книга добавлена</h2>";
        echo "<ul>";
        echo "<li><b>Название:</b> {$title}</li>";
        echo "<li><b>Автор:</b> {$author}</li>";
        echo "<li><b>Год:</b> {$year}</li>";
        echo "<li><b>В наличии:</b> " . ($available ? 'Да' : 'Нет') . "</li>";
        echo "<li><b>Формат:</b> " . ($format === 'ebook' ? 'Электронная' : 'Бумажная') . "</li>";
        echo "</ul>";
    }
} else {
    echo "<p>❌ Неизвестное действие.</p>";
}
 
echo "<br><a href='form.html'>← Назад к форме</a>";

