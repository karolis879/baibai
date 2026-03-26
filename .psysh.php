<?php

// Project-local PsySH configuration.
// The sandbox blocks writing to the default "~/.config/psysh" directory,
// so we redirect PsySH history to the project's writable `storage/`.
return [
    'historyFile' => __DIR__.'/storage/psysh_history',
];

