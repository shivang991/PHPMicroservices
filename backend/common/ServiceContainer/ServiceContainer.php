<?php

declare(strict_types=1);

namespace App\Common\ServiceContainer;

use App\Common\Kernel\ResultWithImplementationErrors;
use Exception;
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

        /**
         * @var ResultWithImplementationErrors<null>
         */
        $result = new ResultWithImplementationErrors();

        if ($this->isRegistered($serviceClass)) {
            $result->addImplementationError("Cannot register service: $serviceClass has already been registered");
        }

        $refl = new ReflectionClass($serviceClass);

        $attributes = $refl->getAttributes(name: Service::class);

        if (count($attributes) === 0) {
            $result->addImplementationError("Cannot register service: $serviceClass does not have the Service attribute");
        }

        if (count($attributes) > 1) {
            $result->addImplementationError("Cannot register service: $serviceClass has more than one Service attribute");
        }

        try {
            $instance = new $serviceClass();
        } catch (Throwable $t) {
            $result->addImplementationError("Failed to instantiate $serviceClass with error: {$t->getMessage()}");
        }

        $this->services[$serviceClass] = $instance;
        return $result;
    }

    public function resolveService(string $serviceClass)
    {
        if (!$this->isRegistered($serviceClass)) {
            throw new Exception("ServiceContainer::resolveService can not resolve service \"$serviceClass\"");
        }
        return $this->services[$serviceClass];
    }
}
