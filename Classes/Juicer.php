<?php

require_once 'FruitContainer.php';
require_once 'Strainer.php';
require_once 'Apple.php';

class Juicer {
    private FruitContainer $container;
    private Strainer $strainer;
    private float $totalJuice = 0;

    public function __construct(float $capacity) {
        $this->container = new FruitContainer($capacity);
        $this->strainer = new Strainer();
    }

    public function simulate(): void {
        for ($i = 1; $i <= 100; $i++) {
            echo "Action $i: ";

            if ($i % 9 === 0) {
                $volume = mt_rand(1, 5);
                $apple = new Apple('red', $volume);
                try {
                    $this->container->addFruit($apple);
                    echo "Added apple (volume {$volume}L)" . PHP_EOL;
                } catch (Exception $e) {
                    echo "Failed to add apple: {$e->getMessage()}" . PHP_EOL;
                }
                continue;
            }

            $fruit = $this->container->removeFruit();
            if (!$fruit) {
                echo "No fruits to squeeze." . PHP_EOL;
                continue;
            }

            try {
                $juice = $this->strainer->squeezeFruit($fruit);
                $this->totalJuice += $juice;
                echo "Squeezed {$fruit->getColor()} apple, got {$juice}L juice." . PHP_EOL;
            } catch (Exception $e) {
                echo "Error: {$e->getMessage()}" . PHP_EOL;
            }
        }

        echo PHP_EOL . "Total juice obtained: {$this->totalJuice}L" . PHP_EOL;
    }
}