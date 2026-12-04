<?php
declare(strict_types=1);

function drawTable(int $cols = 5, int $rows = 5, string $color = '#ff0000'): void
{
	echo '<table>';
	for ($tr = 1; $tr <= $rows; $tr++) {
		echo '<tr>';
		for ($td = 1; $td <= $cols; $td++) {
			if ($tr == 1 || $td == 1) {
				echo '<th style="background-color: ' . htmlspecialchars($color, ENT_QUOTES, 'UTF-8') . ';">' . ($tr * $td) . '</th>';
			} else {
				echo '<td>' . ($tr * $td) . '</td>';
			}
		}
		echo '</tr>';
	}
	echo '</table>';
}

function getMenu(array $items = []): void
{
	echo '<ul>';
	foreach ($items as $link => $title) {
		echo '<li><a href="' . htmlspecialchars($link, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</a></li>';
	}
	echo '</ul>';
}
?>
