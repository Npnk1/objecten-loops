<?php

// 1. De klasse: 3 private properties
class Game
{
    private string $naam;
    private float $prijs;
    private int $downloads;

    public function __construct(string $naam, float $prijs, int $downloads)
    {
        $this->naam = $naam;
        $this->prijs = $prijs;
        $this->downloads = $downloads;
    }

    // Getters: van buitenaf mag je de waarden LEZEN, maar niet direct aanpassen
    public function getNaam(): string
    {
        return $this->naam;
    }

    public function getPrijs(): float
    {
        return $this->prijs;
    }

    public function getDownloads(): int
    {
        return $this->downloads;
    }

    // Methodes die de private properties aanpassen (alleen de klasse zelf mag dat)
    public function geefKorting(int $procent): void
    {
        $this->prijs = round($this->prijs * (100 - $procent) / 100, 2);
    }

    public function voegDownloadsToe(int $aantal): void
    {
        $this->downloads += $aantal;
    }
}

// 2. De verzameling: minimaal 5 objecten
$games = [
    new Game("Minecraft", 29.99, 1500),
    new Game("GTA V", 39.99, 2300),
    new Game("FIFA 26", 69.99, 800),
    new Game("Elden Ring", 59.99, 650),
    new Game("Stardew Valley", 14.99, 400),
];

// 3. Het overzicht: alle objecten met hun properties
function toonOverzicht(array $games, string $titel): void
{
    echo "<h2>$titel</h2>";
    echo "<table border='1' cellpadding='6'>";
    echo "<tr><th>Naam</th><th>Prijs</th><th>Downloads</th></tr>";

    foreach ($games as $game) {
        echo "<tr>";
        echo "<td>" . $game->getNaam() . "</td>";
        echo "<td>&euro; " . number_format($game->getPrijs(), 2, ',', '.') . "</td>";
        echo "<td>" . $game->getDownloads() . "</td>";
        echo "</tr>";
    }

    echo "</table>";
}

toonOverzicht($games, "Voor de loop");

// 4. De loop: bij elk object 2 van de 3 properties aanpassen
foreach ($games as $game) {
    $game->geefKorting(20);      // prijs - 20%
    $game->voegDownloadsToe(100); // downloads + 100
}

// Het overzicht opnieuw tonen
toonOverzicht($games, "Na de loop");
