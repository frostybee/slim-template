<?php

declare(strict_types=1);

/**
 * dd: dump and die.
 *
 * Outputs the location (file and line) where it was called, followed by the
 * content of the supplied variable, then terminates the execution of the
 * application.
 *
 * @param  mixed $data The variable whose content needs to be dumped.
 * @return never
 */
function dd($data): never
{
    $caller = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1)[0];
    $location = ($caller['file'] ?? 'unknown') . ':' . ($caller['line'] ?? '?');

    if (PHP_SAPI === 'cli') {
        echo $location . PHP_EOL;
        var_dump($data);
        exit(1);
    }

    echo '<pre>';
    echo '<strong>dd() called at ' . htmlspecialchars($location) . '</strong>' . "\n\n";
    var_dump($data);
    echo '</pre>';
    exit(1);
}
