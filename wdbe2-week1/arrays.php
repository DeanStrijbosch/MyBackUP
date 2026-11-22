<?php
$cities = ['Amsterdam', 'Rotterdam', 'Utrecht'];

echo $cities[0]; // Amsterdam
echo "<br>";
echo $cities[2]; // Utrecht
echo "<br><br>";

$album = [
    'title' => 'A Night at the Opera',
    'year' => 1975,
    'genre' => 'Rock',
];

echo $album['title'];
echo "<br>";
echo $album['year'];
echo "<br><br>";

$landen = [
    [
        'naam' => 'Nederland',
        'inwonertal' => 17900000,
        'steden' => ['Amsterdam', 'Rotterdam', 'Utrecht'],
        'talen' => ['Nederlands', 'Fries'],
    ],
    [
        'naam' => 'België',
        'inwonertal' => 11800000,
        'steden' => ['Brussel', 'Antwerpen', 'Gent'],
        'talen' => ['Nederlands', 'Frans', 'Duits'],
    ],
    [
        'naam' => 'Zwitserland',
        'inwonertal' => 8800000,
        'steden' => ['Zürich', 'Genève', 'Bern'],
        'talen' => ['Duits', 'Frans', 'Italiaans', 'Reto-Romaans'],
    ],
];

echo $landen[1]['naam'];
echo "<br>";
echo $landen[2]['inwonertal'];
echo "<br><br>";
echo $landen[0]['steden'][1];
echo "<br>";
echo $landen[1]['talen'][2];
echo "<br><br>";

foreach ($landen as $land) {
    echo $land['naam'] . ': ' . $land['inwonertal']
        . ' (' . count($land['talen']) . ' talen)<br>';
}
?>