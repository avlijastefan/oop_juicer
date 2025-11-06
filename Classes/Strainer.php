<?php

require_once __DIR__ . '/../interfaces/Squeezable.php';

class Strainer {
    public function squeezeFruit(Squeezable $fruit): float {
        return $fruit->squeeze();
    }
}