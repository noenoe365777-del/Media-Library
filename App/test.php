<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Shared\Contracts\BaseRepositoryInterface;

var_dump(
    interface_exists(
        BaseRepositoryInterface::class
    )
);