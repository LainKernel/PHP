<?php

declare(strict_types=1);

function drawTable(int $cols = 10, int $rows = 10, string $color = '#ffff00'): int
{
    static $count = 0;
    $count++;

    echo '<table>';
    for ($r = 1; $r <= $rows; $r++) {
        echo '<tr>';
        for ($c = 1; $c <= $cols; $c++) {
            if ($r === 1 || $c === 1) {
                echo '<th style="background-color: ' . htmlspecialchars($color) . ';">' . ($r * $c) . '</th>';
            } else {
                echo '<td>' . ($r * $c) . '</td>';
            }
        }
        echo '</tr>';
    }
    echo '</table>';

    return $count;
}


function getMenu(array $menu, bool $vertical = true): void
{
    $style = $vertical ? '' : ' style="display: inline; margin-right: 15px;"';

    echo '<ul>';
    foreach ($menu as $item) {
        echo "<li{$style}><a href='{$item['href']}'>{$item['link']}</a></li>";
    }
    echo '</ul>';
}
