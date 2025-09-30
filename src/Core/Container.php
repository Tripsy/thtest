<?php

declare(strict_types=1);

namespace ThinkHuge\Core;

class Container
{
    protected array $bindings = [];
    protected array $instances = [];

    public function bind(string $abstract, mixed $concrete, bool $singleton = false): void
    {
        $this->bindings[$abstract] = [
            'concrete' => $concrete,
            'singleton' => $singleton
        ];
    }

    public function instance(string $abstract, object $instance): void
    {
        $this->instances[$abstract] = $instance;
    }

    /**
     * @throws \Exception
     */
    public function make(string $abstract): object
    {
        // Return if already resolved as instance
        if (isset($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }

        // Get binding or use abstract as concrete
        if (isset($this->bindings[$abstract])) {
            $binding = $this->bindings[$abstract];
            $concrete = $binding['concrete'];
            $isSingleton = $binding['singleton'];
        } else {
            $concrete = $abstract;
            $isSingleton = false;
        }

        // Resolve the concrete
        $object = $this->resolveConcrete($concrete);

        // Store singleton instances
        if ($isSingleton) {
            $this->instances[$abstract] = $object;
        }

        return $object;
    }

    /**
     * @throws \Exception
     */
    private function resolveConcrete(mixed $concrete): object
    {
        if (is_callable($concrete)) {
            // If it's a closure/factory, call it
            return $concrete($this);
        } elseif (is_string($concrete) && class_exists($concrete)) {
            // If it's a class name, resolve it
            return $this->resolve($concrete);
        } else {
            throw new \Exception('Cannot resolve concrete: ' . gettype($concrete));
        }
    }

    /**
     * @throws \ReflectionException
     * @throws \Exception
     */
    public function resolve(string $class): object
    {
        $reflection = new \ReflectionClass($class);

        if (!$reflection->isInstantiable()) {
            throw new \Exception("Class {$class} is not instantiable");
        }

        $constructor = $reflection->getConstructor();

        if ($constructor === null) {
            return new $class();
        }

        $parameters = $constructor->getParameters();
        $dependencies = $this->resolveDependencies($parameters);

        return $reflection->newInstanceArgs($dependencies);
    }

    /**
     * @throws \Exception
     */
    private function resolveDependencies(array $parameters): array
    {
        $dependencies = [];

        foreach ($parameters as $parameter) {
            $type = $parameter->getType();

            if ($type && !$type->isBuiltin()) {
                $dependencies[] = $this->make($type->getName());
            } elseif ($parameter->isDefaultValueAvailable()) {
                $dependencies[] = $parameter->getDefaultValue();
            } else {
                throw new \Exception("Cannot resolve dependency: {$parameter->getName()}");
            }
        }

        return $dependencies;
    }
}
