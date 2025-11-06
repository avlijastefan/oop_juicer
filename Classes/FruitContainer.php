<?php

class FruitContainer {
    private float $capacity;
    private array $fruits = [];

    public function __construct(float $capacity) {
        $this->capacity = $capacity;
    }

    public function addFruit(Fruit $fruit): void {
        $used = array_sum(array_map(fn($f) => $f->getVolume(), $this->fruits));
        if ($used + $fruit->getVolume() > $this->capacity) {
            throw new Exception("Not enough space in the container!");
        }
        $this->fruits[] = $fruit;
    }

    public function countFruits(): int {
        return count($this->fruits);
    }

    public function remainingCapacity(): float {
        $used = array_sum(array_map(fn($f) => $f->getVolume(), $this->fruits));
        return $this->capacity - $used;
    }

    public function getFruits(): array {
        return $this->fruits;
    }

    public function removeFruit(): ?Fruit {
        return array_shift($this->fruits);
    }
}