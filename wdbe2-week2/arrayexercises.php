<?php
$games = ['Minecraft', 'The Sims', 'Mario Kart', 'Stardew Valley'];

echo 'First game - Index ' . array_key_first($games) . ': ' . reset($games) . '<br>';
echo 'Last game - Index ' . array_key_last($games) . ': ' . end($games) . '<br>';

foreach ($games as $index => $game) {
    echo 'Index ' . $index . ': ' . $game . '<br>';
}

$recipe = [
    'name' => 'Pancakes',
    'preparation_time' => 25,
    'vegetarian' => true,
];

echo 'Recipe: ' . $recipe['name'] . '<br>';
echo 'Preparation time: ' . $recipe['preparation_time'] . ' minutes<br>';
echo 'Vegetarian: ' . ($recipe['vegetarian'] ? 'Yes' : 'No') . '<br>';

$books = [
    ['title' => 'Matilda', 'author' => 'Roald Dahl', 'year' => 1988],
    ['title' => 'The Hobbit', 'author' => 'J. R. R. Tolkien', 'year' => 1937],
    ['title' => 'The Little Prince', 'author' => 'Antoine de Saint-Exupery', 'year' => 1943],
];

echo 'Second book title: ' . $books[1]['title'];

foreach ($books as $book) {
    echo '<br>Title: ' . $book['title'] . ', Author: ' . $book['author'];
}

echo '<br>Publication year of the third book: ' . $books[2]['year'] . '<br>';

$animals = [
    [
        'name' => 'lion',
        'habitat' => 'savanna',
        'food' => ['zebra', 'wildebeest'],
    ],
    [
        'name' => 'penguin',
        'habitat' => 'coast',
        'food' => ['fish', 'squid'],
    ],
    [
        'name' => 'panda',
        'habitat' => 'bamboo forest',
        'food' => ['bamboo'],
    ],
];

echo 'Penguin: ' . $animals[1]['name'] . '<br>';
echo 'Habitat: ' . $animals[1]['habitat'] . '<br>';
echo 'Lion first food: ' . $animals[0]['food'][0] . '<br>';

foreach ($animals as $animal) {
    echo $animal['name'] . ' has ' . count($animal['food']) . ' types of food.<br>';
}

$dishes = [
    [
        'name' => 'Tomato soup',
        'price' => 6.50,
        'ingredients' => ['tomato', 'onion', 'stock'],
    ],
    [
        'name' => 'Vegetable lasagna',
        'price' => 12.00,
        'ingredients' => ['zucchini', 'tomato', 'cheese'],
    ],
];

foreach ($dishes as $dish) {
    echo $dish['name'] . ': ' . number_format($dish['price'], 2) . '<br>';
    foreach ($dish['ingredients'] as $ingredient) {
        echo '- ' . $ingredient . '<br>';
    }
}

echo 'Second ingredient in vegetable lasagna: ' . $dishes[1]['ingredients'][1] . '<br>';

$weather = [
    [
        'city' => 'Utrecht',
        'temperatures' => [17, 19, 16],
    ],
    [
        'city' => 'Ghent',
        'temperatures' => [18, 20, 17],
    ],
    [
        'city' => 'Bonn',
        'temperatures' => [16, 18, 15],
    ],
];

echo 'Temperature in Ghent on the second day: ' . $weather[1]['temperatures'][1] . '°C<br>';

foreach ($weather as $cityWeather) {
    echo $cityWeather['city'] . ' temperatures: ';
    foreach ($cityWeather['temperatures'] as $temperature) {
        echo $temperature . '°C ';
    }
    echo '<br>';
}

$totalTemperatureReadings = 0;
foreach ($weather as $cityWeather) {
    $totalTemperatureReadings += count($cityWeather['temperatures']);
}

echo 'Total temperature readings: ' . $totalTemperatureReadings . '<br>';

$teams = [
    [
        'name' => 'Oranje',
        'home_country' => 'The Netherlands',
        'players' => ['Milan', 'Noor', 'Sam'],
    ],
    [
        'name' => 'The Red Devils',
        'home_country' => 'Belgium',
        'players' => ['Alex', 'Bo', 'Charlie'],
    ],
];

echo 'Second team home country: ' . $teams[1]['home_country'] . '<br>';

foreach ($teams as $team) {
    echo $team['name'] . ':<br>';
    foreach ($team['players'] as $player) {
        echo '- ' . $player . '<br>';
    }
}

echo $teams[0]['name'] . ' has ' . count($teams[0]['players']) . ' players.<br>';

$playlist = [
    [
        'album' => 'A Night at the Opera',
        'artist' => 'Queen',
        'tracks' => ['Death on Two Legs', 'Lazing on a Sunday Afternoon', 'You\'re My Best Friend'],
    ],
    [
        'album' => 'Discovery',
        'artist' => 'Daft Punk',
        'tracks' => ['One More Time', 'Aerodynamic', 'Digital Love'],
    ],
];

echo 'Artist of the first album: ' . $playlist[0]['artist'] . '<br>';
echo 'Third track on Discovery: ' . $playlist[1]['tracks'][2] . '<br>';

foreach ($playlist as $album) {
    echo 'Album: ' . $album['album'] . '<br>';
    echo 'Artist: ' . $album['artist'] . '<br>';
    echo 'Tracks:<br>';
    foreach ($album['tracks'] as $track) {
        echo '- ' . $track . '<br>';
    }
}

$festival = [
    'name' => 'Park Festival',
    'days' => [
        [
            'date' => 'Friday',
            'stages' => [
                ['name' => 'Main Stage', 'artists' => ['The Satellites', 'Nova']],
                ['name' => 'Garden Stage', 'artists' => ['Echo Park']],
            ],
        ],
        [
            'date' => 'Saturday',
            'stages' => [
                ['name' => 'Main Stage', 'artists' => ['The Comets']],
                ['name' => 'Garden Stage', 'artists' => ['Blue Harbour', 'Mira']],
            ],
        ],
    ],
];

echo 'Festival: ' . $festival['name'] . '<br>';
echo 'Second festival day: ' . $festival['days'][1]['date'] . '<br>';
echo 'First artist on the Main Stage on Friday: ' . $festival['days'][0]['stages'][0]['artists'][0] . '<br>';

foreach ($festival['days'] as $day) {
    echo $day['date'] . ':<br>';
    foreach ($day['stages'] as $stage) {
        echo $stage['name'] . ': ';
        foreach ($stage['artists'] as $artist) {
            echo $artist . ' ';
        }
        echo '<br>';
    }
}

$saturdayArtistCount = 0;
foreach ($festival['days'][1]['stages'] as $stage) {
    $saturdayArtistCount += count($stage['artists']);
}

echo 'Artists playing on Saturday: ' . $saturdayArtistCount . '<br>';

$school = [
    'name' => 'Horizon School',
    'classes' => [
        [
            'name' => 'Class A',
            'students' => [
                [
                    'name' => 'Amina',
                    'subjects' => [
                        ['name' => 'PHP', 'grades' => [7, 8]],
                        ['name' => 'Database', 'grades' => [6, 8]],
                    ],
                ],
                [
                    'name' => 'Bram',
                    'subjects' => [
                        ['name' => 'PHP', 'grades' => [8, 9]],
                        ['name' => 'Database', 'grades' => [7, 7]],
                    ],
                ],
            ],
        ],
    ],
];

echo 'School: ' . $school['name'] . '<br>';
echo 'Amina\'s second PHP grade: ' . $school['classes'][0]['students'][0]['subjects'][0]['grades'][1] . '<br>';

foreach ($school['classes'] as $class) {
    echo '<br>' . $class['name'] . '<br>';
    foreach ($class['students'] as $student) {
        echo 'Student: ' . $student['name'] . '<br>';
        $gradeTotal = 0;
        $gradeCount = 0;
        foreach ($student['subjects'] as $subject) {
            echo 'Subject: ' . $subject['name'] . ', grades: ';
            foreach ($subject['grades'] as $grade) {
                echo $grade . ' ';
                $gradeTotal += $grade;
                $gradeCount++;
            }
            echo '<br>';
        }
        if ($gradeCount > 0) {
            $average = $gradeTotal / $gradeCount;
            echo 'Average grade: ' . number_format($average, 2) . '<br>';
        }
    }
}

$aminaGradeCount = 0;
foreach ($school['classes'][0]['students'][0]['subjects'] as $subject) {
    $aminaGradeCount += count($subject['grades']);
}

echo 'Amina has ' . $aminaGradeCount . ' grades in total.';