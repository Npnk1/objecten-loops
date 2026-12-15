<?php

// A class is a template. Every game we make from it is an object.
class Game
{
    // 3 private properties: they can only be changed from inside this class
    private $naam;
    private $prijs;
    private $downloads;
    private $genre;
    private $platform;

    // The constructor runs automatically when we write: new Game(...)
    // It puts the values into the properties. $this means "this object".
    public function __construct($naam, $prijs, $downloads, $genre, $platform) 
    {
        $this->naam = $naam;
        $this->prijs = $prijs;
        $this->downloads = $downloads;
        $this->genre = $genre;
        $this->platform = $platform;
    }

    
    public function setGenre($genre) {
        $this->genre = $genre;
    }

    public function setPlatform($platform) {
        $this->platform = $platform;
    }

    // Changes a private property from inside the class: price - 5
    public function korting()
    {
        $this->prijs = $this->prijs - 5;
    }

    // Changes a private property from inside the class: downloads + 100
    public function download()
    {
        $this->downloads = $this->downloads + 100;
    }

    // Shows the game on the screen. The dot joins the text together.
    public function toon()
    {
        echo $this->naam . " - " . $this->prijs . " euro - " . $this->downloads . " downloads - " . $this->genre . " - " . $this->platform . "<br>";
    }
}

// An array with 5 game objects
$games = [
    new Game("Minecraft", 30, 1500, "Sandbox", "PC"),
    new Game("GTA V", 40, 2300, "Action", "PC"),
    new Game("FIFA 26", 70, 800, "Sports", "PlayStation"),
    new Game("Elden Ring", 60, 650, "RPG", "Xbox"),
    new Game("Stardew Valley", 15, 400, "Simulation", "PC"),
];

// Loop 1: show all games BEFORE the changes
// foreach takes the games one by one and stops after the last one
foreach ($games as $game) {
    $game->toon();
}

// Loop 2: change 2 of the 3 properties of every game (price and downloads)
foreach ($games as $game) {
    $game->korting();
    $game->download();
}

echo "<br>";

// Loop 3: show all games AFTER the changes, so you can see the difference
foreach ($games as $game) {
    $game->toon();
}
