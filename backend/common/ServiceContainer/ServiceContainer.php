<?php

declare(strict_types=1);

namespace App\Common\ServiceContainer;

use App\Common\Exceptions\ImplementationException;
use ReflectionClass;
use Throwable;

class ServiceContainer
{
    protected array $services = [];

    public function isRegistered(string $serviceClass)
    {
        return array_key_exists($serviceClass, $this->services);
    }

    public function registerService(string $serviceClass)
    {
        if ($this->isRegistered($serviceClass)) {
            throw new ImplementationException("Cannot register service: $serviceClass has already been registered");
        }

        $refl = new ReflectionClass($serviceClass);

        $attributes = $refl->getAttributes(name: Service::class);

        if (count($attributes) === 0) {
            throw new ImplementationException("Cannot register service: $serviceClass does not have the Service attribute");
        }

        if (count($attributes) > 1) {
            throw new ImplementationException("Cannot register service: $serviceClass has more than one Service attribute");
        }

        try {
            $instance = new $serviceClass();
        } catch (Throwable $t) {
            throw new ImplementationException("Failed to instantiate $serviceClass with error: {$t->getMessage()}");
        }

        $this->services[$serviceClass] = $instance;
    }

    public function resolveService(string $serviceClass)
    {
        if (!$this->isRegistered($serviceClass)) {
            throw new ImplementationException("Cannot resolve service: $serviceClass is not registered");
        }
        return $this->services[$serviceClass];
    }
}
