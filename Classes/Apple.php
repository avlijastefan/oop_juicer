<?php
require_once __DIR__ . '/../interfaces/Squeezable.php';
require_once 'Fruit.php';

class Apple extends Fruit implements Squeezable {
    private bool $isRotten;

    public function __construct(string $color, float $volume) {
        parent::__construct($color, $volume);
        $this->isRotten = (mt_rand(1, 100) <= 20);
    }

    public function isRotten(): bool {
        return $this->isRotten;
    }

    public function squeeze(): float {
        if ($this->isRotten) {
            throw new Exception("Cannot squeeze rotten apple!");
        }
        return $this->volume * 0.5; 
    }
}