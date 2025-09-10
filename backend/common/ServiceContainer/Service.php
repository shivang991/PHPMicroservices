<?php

declare(strict_types=1);

namespace App\Common\ServiceContainer;

use Attribute;

#[Attribute]
class Service
{
    public function __construct() {}
}
