<?php

use Flyokai\User\Bootstrap\Bootstrap;
use Flyokai\Application\Bootstrap\Registry;

Registry::addModule(
    'flyokai/user',
    Bootstrap::class,
    after: ['flyokai/application']
);
