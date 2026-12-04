<?php
// Лабораторная работа №9. 

$x_start = 8.0;        
$encounting = 16;     // количество вычислений
$step = 1.0;          // шаг изменения аргумента
$min_value = -1000.0; 
$max_value = 2000.0;  
$type = 'D';          
$cycle = 'for';     

if (isset($_GET['start']) && is_numeric($_GET['start'])) {
    $x_start = max(-10000.0, min(10000.0, (float) $_GET['start']));
}
if (isset($_GET['count']) && filter_var($_GET['count'], FILTER_VALIDATE_INT) !== false) {
    $encounting = max(1, min(1000, (int) $_GET['count']));
}
if (isset($_GET['step']) && is_numeric($_GET['step'])) {
    $possible_step = (float) $_GET['step'];
    if ($possible_step != 0.0 && abs($possible_step) <= 1000) {
        $step = $possible_step;
    }
}
if (isset($_GET['min']) && is_numeric($_GET['min'])) {
    $min_value = (float) $_GET['min'];
}
if (isset($_GET['max']) && is_numeric($_GET['max'])) {
    $max_value = (float) $_GET['max'];
}
if (isset($_GET['type']) && in_array($_GET['type'], ['A', 'B', 'C', 'D', 'E'], true)) {
    $type = $_GET['type'];
}
if (isset($_GET['cycle']) && in_array($_GET['cycle'], ['for', 'while', 'do-while'], true)) {
    $cycle = $_GET['cycle'];
}
if ($min_value >= $max_value) {
    $min_value = -1000.0;
    $max_value = 2000.0;
}

function escapeHtml($value): string 
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); //кавычки и некор.символы
}

function formatNumber(float $number): string //преобразование
{

    return rtrim(rtrim(number_format($number, 6, '.', ''), '0'), '.') ?: '0';
}

function evaluateFunction(float $x): ?float
{
    
    if ($x <= 10) {
        $result = 3 * $x * $x + 2;
    } elseif ($x < 20) {
        $result = 5 * $x + 7;
    } else {
        
        if (abs(22 - $x) < 1e-9) {
            return null;
        }
        $result = $x / (22 - $x);
    }
    if (!is_finite($result)) {
        return null;
    }
    return round($result, 3);
}

$records = [];
$stopped_by_limit = false;

//  Если значение вышло за границы, вычисления прекращаются
$addRecord = function (float $x) use (&$records, &$stopped_by_limit, $min_value, $max_value): bool {
    $f = evaluateFunction($x);
    if ($f !== null && ($f < $min_value || $f > $max_value)) {
        $stopped_by_limit = true;
        return false;
    }
    $records[] = ['x' => $x, 'value' => $f];
    return true;
};

switch ($cycle) {
    case 'while':
        $i = 0;
        $x = $x_start;
        while ($i < $encounting) {
            if (!$addRecord($x)) {
                break;
            }
            $i++;
            $x += $step;
        }
        break;

    case 'do-while':
        $i = 0;
        $x = $x_start;
        do {
            if (!$addRecord($x)) {
                break;
            }
            $i++;
            $x += $step;
        } while ($i < $encounting);
        break;

    default:
        for ($i = 0, $x = $x_start; $i < $encounting; $i++, $x += $step) {
            if (!$addRecord($x)) {
                break;
            }
        }
        break;
}

$validValues = [];
foreach ($records as $record) {
    if ($record['value'] !== null) {
        $validValues[] = $record['value'];
    }
}
$total = array_sum($validValues); //сумма
$average = count($validValues) > 0 ? $total / count($validValues) : null; //кол-во чисел
$minimum = count($validValues) > 0 ? min($validValues) : null; //мин значение
$maximum = count($validValues) > 0 ? max($validValues) : null;

$typeNames = [
    'A' => 'Текст',
    'B' => 'Маркированный список',
    'C' => 'Нумерованный список',
    'D' => 'Таблица',
    'E' => 'Блоки',
];

function displayResult(?float $result): string
{
    return $result === null ? 'error' : number_format($result, 3, '.', '');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Лабораторная работа №9: вычисление кусочно заданной функции, вариант №3, PHP">
    <title>Биябева Анастасия Алексеевна · 251-361 · Лабораторная №9 · Вариант 3</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <div class="brand"><img src="https://commons.wikimedia.org/wiki/Special:FilePath/LogoMospolytech.jpg" alt="Официальный логотип Московского Политеха" width="46" height="46"><span>Московский Политех</span></div>
        <div class="header-details">
            <strong>Биябева Анастасия Алексеевна</strong>
            <span>Группа 251-361 · Лабораторная работа №9 · Вариант №3</span>
        </div>
    </div>
</header>
<main class="main-content">
    <div class="content-width">
        <div class="page-heading"><span class="eyebrow">PHP · ЦИКЛЫ И УСЛОВИЯ</span><h1>Табулирование функции</h1><p>Вычисление значений функции по варианту №3 с помощью циклов и условных операторов.</p></div>
        <section class="panel formula-section" aria-labelledby="formula-title">
            <h2 id="formula-title">Функция варианта №3</h2>
            <div class="piecewise" aria-label="f(x) равно: 3x в квадрате плюс 2 при x меньше либо равно 10; 5x плюс 7 при 10 меньше x меньше 20; x делить на 22 минус x при x больше либо равно 20">
                <span class="fx">f(x) =</span><span class="brace">{</span>
                <div class="cases"><div><b>3x² + 2</b><span>x ≤ 10</span></div><div><b>5x + 7</b><span>10 &lt; x &lt; 20</span></div><div><b>x / (22 − x)</b><span>x ≥ 20</span></div></div>
            </div>
            <p class="hint">При x = 22 возникает деление на ноль, поэтому выводится <code>error</code>.</p>
        </section>
        <section class="panel" aria-labelledby="settings-title">
            <h2 id="settings-title">Параметры вычисления</h2>
            <form method="get" action="index.php" class="settings-form">
                <div class="fields">
                    <label>Начальное x<input type="number" name="start" step="any" value="<?= escapeHtml(formatNumber($x_start)) ?>" required></label>
                    <label>Количество<input type="number" name="count" min="1" max="1000" value="<?= $encounting ?>" required></label>
                    <label>Шаг<input type="number" name="step" step="any" value="<?= escapeHtml(formatNumber($step)) ?>" required></label>
                    <label>Минимум f(x)<input type="number" name="min" step="any" value="<?= escapeHtml(formatNumber($min_value)) ?>" required></label>
                    <label>Максимум f(x)<input type="number" name="max" step="any" value="<?= escapeHtml(formatNumber($max_value)) ?>" required></label>
                    <label>Цикл<select name="cycle"><option value="for" <?= $cycle === 'for' ? 'selected' : '' ?>>for</option><option value="while" <?= $cycle === 'while' ? 'selected' : '' ?>>while</option><option value="do-while" <?= $cycle === 'do-while' ? 'selected' : '' ?>>do...while</option></select></label>
                    <label>Тип вывода<select name="type">
                        <?php foreach ($typeNames as $code => $label): ?>
                        <option value="<?= escapeHtml($code) ?>" <?= $code === $type ? 'selected' : '' ?>><?= escapeHtml($code . ' — ' . $label) ?></option>
                        <?php endforeach; ?>
                    </select></label>
                </div>
                <button class="submit-button" type="submit">Вычислить</button>
            </form>
        </section>
        <section class="panel" aria-labelledby="results-title">
            <div class="section-top"><h2 id="results-title">Результаты вычислений</h2><span class="count-pill"><?= count($records) ?> значений</span></div>
            <?php if ($stopped_by_limit): ?><p class="notice">Вычисления остановлены: значение функции вышло за заданный диапазон.</p><?php endif; ?>
            <?php if (!$records): ?>
                <p class="empty-state">Нет результатов в выбранном диапазоне.</p>
            <?php else: ?>
                <?php switch ($type):
                    case 'A': ?>
                        <div class="text-results">
                            <?php foreach ($records as $record): ?>
                                f(<?= escapeHtml(formatNumber($record['x'])) ?>) = <?= escapeHtml(displayResult($record['value'])) ?><br>
                            <?php endforeach; ?>
                        </div>
                        <?php break;
                    case 'B': ?>
                        <ul class="list-results">
                            <?php foreach ($records as $record): ?><li>f(<?= escapeHtml(formatNumber($record['x'])) ?>) = <?= escapeHtml(displayResult($record['value'])) ?></li><?php endforeach; ?>
                        </ul>
                        <?php break;
                    case 'C': ?>
                        <ol class="list-results">
                            <?php foreach ($records as $record): ?><li>f(<?= escapeHtml(formatNumber($record['x'])) ?>) = <?= escapeHtml(displayResult($record['value'])) ?></li><?php endforeach; ?>
                        </ol>
                        <?php break;
                    case 'E': ?>
                        <div class="block-results">
                            <?php foreach ($records as $record): ?><div class="result-block">f(<?= escapeHtml(formatNumber($record['x'])) ?>) = <?= escapeHtml(displayResult($record['value'])) ?></div><?php endforeach; ?>
                        </div>
                        <?php break;
                    default: ?>
                        <div class="table-scroll"><table class="results-table"><thead><tr><th>№</th><th>Аргумент x</th><th>Значение f(x)</th></tr></thead><tbody>
                            <?php foreach ($records as $index => $record): ?><tr><td><?= $index + 1 ?></td><td><?= escapeHtml(formatNumber($record['x'])) ?></td><td><?= escapeHtml(displayResult($record['value'])) ?></td></tr><?php endforeach; ?>
                        </tbody></table></div>
                <?php endswitch; ?>
            <?php endif; ?>
        </section>
        <section class="panel" aria-labelledby="stats-title">
            <h2 id="stats-title">Статистика</h2>
            <div class="stats">
                <div><span>Минимум</span><strong><?= $minimum === null ? '—' : escapeHtml(displayResult($minimum)) ?></strong></div>
                <div><span>Максимум</span><strong><?= $maximum === null ? '—' : escapeHtml(displayResult($maximum)) ?></strong></div>
                <div><span>Среднее</span><strong><?= $average === null ? '—' : escapeHtml(displayResult(round($average, 3))) ?></strong></div>
                <div><span>Сумма</span><strong><?= escapeHtml(displayResult(round($total, 3))) ?></strong></div>
            </div>
            <p class="hint">Значения <code>error</code> не включаются в статистику.</p>
        </section>
    </div>
</main>
<footer class="site-footer"><div class="footer-inner"><span>Лабораторная работа №9 · Вариант №3</span><span>Тип верстки: <?= escapeHtml($type . ' — ' . $typeNames[$type]) ?> · Цикл: <?= escapeHtml($cycle) ?></span></div></footer>
</body>
</html>
