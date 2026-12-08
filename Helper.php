<?php
declare(strict_types=1);

require_once __DIR__ . '/../examples/data.php';

function check(bool $condition, string $label): void
{
    if (!$condition) {
        fwrite(STDERR, "ECHEC : $label\n");
        exit(1);
    }
    echo "OK : $label\n";
}