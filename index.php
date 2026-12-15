<?php

class Game
{
    private $naam;
    private $prijs;
    private $downloads;

    public function __construct($naam, $prijs, $downloads)
    {
        $this->naam = $naam;
        $this->prijs = $prijs;
        $this->downloads = $downloads;
    }

    public function korting()
    {
        $this->prijs = $this->prijs - 5;
    }

    public function download()
    {
        $this->downloads = $this->downloads + 100;
    }

    public function toon()
    {
        echo $this->naam . " - " . $this->prijs . " euro - " . $this->downloads . " downloads<br>";
    }
}

$games = [
    new Game("Minecraft", 30, 1500),
    new Game("GTA V", 40, 2300),
    new Game("FIFA 26", 70, 800),
    new Game("Elden Ring", 60, 650),
    new Game("Stardew Valley", 15, 400),
];

foreach ($games as $game) {
    $game->toon();
}

foreach ($games as $game) {
    $game->korting();
    $game->download();
}

echo "<br>";

foreach ($games as $game) {
    $game->toon();
}
