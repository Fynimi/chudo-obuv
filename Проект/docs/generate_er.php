<?php
/**
 * Генератор ER-диаграммы (PlantUML) из реальной схемы SQLite.
 * Запуск: php docs/generate_er.php
 * Результат: docs/er-diagram.puml (+ er-diagram.mmd для Mermaid)
 */

$dbPath = __DIR__ . '/../database/database.sqlite';
if (!is_file($dbPath)) {
    fwrite(STDERR, "БД не найдена: {$dbPath}\n");
    exit(1);
}

$db = new PDO('sqlite:' . $dbPath);
$business = [
    'roles', 'users', 'categories', 'subcategories', 'products',
    'sizes', 'stock_items', 'orders', 'order_items', 'password_reset_tokens',
];
$typeMap = [
    'INTEGER'  => 'int',
    'varchar'  => 'varchar(255)',
    'datetime' => 'datetime',
    'date'     => 'date',
    'TEXT'     => 'text',
    'numeric'  => 'decimal(10,2)',
];

// ---------- PlantUML ----------
$out = [];
$out[] = '%% ============================================================';
$out[] = '%% ER-диаграмма БД интернет-магазина «Чудо Обувь» (Laravel + SQLite)';
$out[] = '%% Сгенерирована автоматически из реальной схемы database/database.sqlite';
$out[] = '%% Просмотр: https://www.plantuml.com/plantuml или VS Code (PlantUML)';
$out[] = '%% ============================================================';
$out[] = '@startuml ChudoObuvER';
$out[] = 'left to right direction';
$out[] = 'hide circle';
$out[] = 'skinparam linetype ortho';
$out[] = 'skinparam dpi 150';
$out[] = 'skinparam entity {';
$out[] = '  BackgroundColor #FDF6E3';
$out[] = '  BorderColor #B58900';
$out[] = '}';
$out[] = '';

$relations = []; // [parent, child, fkCol, pkCol, cascade]
foreach ($business as $t) {
    $cols = $db->query("PRAGMA table_info({$t})")->fetchAll(PDO::FETCH_ASSOC);
    $fks  = $db->query("PRAGMA foreign_key_list({$t})")->fetchAll(PDO::FETCH_ASSOC);
    $fkCols = array_column($fks, 'from');

    $out[] = "entity \"{$t}\" as {$t} {";
    foreach ($cols as $c) {
        $type = $typeMap[$c['type']] ?? strtolower($c['type']);
        $tag  = $c['pk'] ? ' <<PK>>' : (in_array($c['name'], $fkCols) ? ' <<FK>>' : '');
        if (!$c['notnull'] && !$c['pk']) {
            $tag .= ' {nullable}';
        }
        $out[] = "  {$c['name']} : {$type}{$tag}";
    }
    $out[] = '}';
    $out[] = '';

    foreach ($fks as $f) {
        if (!in_array($f['table'], $business)) {
            continue;
        }
        $relations[] = [$f['table'], $t, $f['from'], $f['to'], $f['on_delete']];
    }
}

foreach ($relations as [$parent, $child, $fkCol, $pkCol, $onDelete]) {
    $card = $onDelete === 'CASCADE' ? '}o--||' : '}o--o|';
    $out[] = "{$parent} {$card} {$child} : {$fkCol} → {$pkCol}";
}
$out[] = '';
$out[] = 'legend right';
$out[] = '  |Связь|Мощность|';
$out[] = '  |}o--|||один ко многим, ON DELETE CASCADE|';
$out[] = '  |}o--o||один ко многим, RESTRICT / SET NULL|';
$out[] = 'endlegend';
$out[] = '@enduml';

file_put_contents(__DIR__ . '/er-diagram.puml', implode("\n", $out) . "\n");
echo "OK: docs/er-diagram.puml\n";

// ---------- Mermaid (для вставки в README/GitHub) ----------
$m = ['erDiagram'];
$tableCols = [];
foreach ($business as $t) {
    $cols = $db->query("PRAGMA table_info({$t})")->fetchAll(PDO::FETCH_ASSOC);
    $fks  = $db->query("PRAGMA foreign_key_list({$t})")->fetchAll(PDO::FETCH_ASSOC);
    $fkCols = array_column($fks, 'from');
    $lines = [];
    foreach ($cols as $c) {
        $type = preg_replace('/[^a-zA-Z0-9_]/', '', $typeMap[$c['type']] ?? strtolower($c['type']));
        $keys = [];
        if ($c['pk']) $keys[] = 'PK';
        elseif (in_array($c['name'], $fkCols)) $keys[] = 'FK';
        if (!$c['notnull'] && !$c['pk']) $keys[] = 'nullable';
        $keyStr = $keys ? ' "' . implode(', ', $keys) . '"' : '';
        $lines[] = "        {$type} {$c['name']}{$keyStr}";
    }
    $tableCols[$t] = $lines;
}
foreach ($tableCols as $t => $lines) {
    $m[] = "    {$t} {";
    $m = array_merge($m, $lines);
    $m[] = '    }';
}
foreach ($relations as [$parent, $child, $fkCol, $pkCol, $onDelete]) {
    $rel = $onDelete === 'CASCADE' ? '||--o{' : '|o--o{';
    $label = str_replace('_', ' ', rtrim(preg_replace('/_id$/', '', $fkCol), '_')) ?: $fkCol;
    $m[] = "    {$parent} {$rel} {$child} : \"{$label}\"";
}
file_put_contents(__DIR__ . '/er-diagram.mmd', implode("\n", $m) . "\n");
echo "OK: docs/er-diagram.mmd\n";
