<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($v): string { return 'R$ ' . number_format((float)$v, 2, ',', '.'); }
function dataBR($v): string { return $v ? date('d/m/Y', strtotime($v)) : '—'; }