# Week 10 -- Recap

← [Week 09 -- Webcalculator
Project](wdbe_week_09_webcalculator_project.md) \|
[Inhoud](wdbe_week_00_overzicht.md)

------------------------------------------------------------------------

## Leerdoelen

Studenten kunnen:

-   de kernstof uit week 1--9 zelfstandig toepassen
-   kennis combineren in kleine programmeerproblemen
-   eigen code testen en uitleggen
-   zwakke onderdelen herkennen
-   een kleine applicatie zonder stappenplan bouwen

------------------------------------------------------------------------

## Theorie

### Wat moet je nu beheersen?

Je hebt gewerkt met PHP-uitvoer, variabelen en datatypes, operators en
condities, debugging, functies, strings, formulieren, GET/POST,
validatie, includes en servervariabelen.

Deze week is geen leesweek. Gebruik de samenvatting alleen wanneer je
vastloopt en probeer opdrachten eerst uit je hoofd.

### Kernspiekbrief

``` php
<?php

$name = "Sofie";
$age = 21;
$isStudent = true;

if ($age >= 18)
{
    echo "Volwassen";
}

function add($a, $b)
{
    return $a + $b;
}
```

Belangrijke hulpmiddelen zijn onder andere `var_dump()`, `isset()`,
`is_numeric()`, stringfuncties en `$_SERVER['REQUEST_METHOD']`.

------------------------------------------------------------------------

## AI als hulpmiddel

AI mag je gebruiken als **programmeermate**, niet als vervanging van je
eigen denkwerk.

Gebruik AI bijvoorbeeld om:

-   een foutmelding te laten uitleggen;
-   een stukje code te laten controleren;
-   alternatieve oplossingen te vergelijken;
-   testgevallen te bedenken;
-   uitleg te vragen over code die je nog niet begrijpt.

**Belangrijk:** code die je inlevert moet je zelf kunnen uitleggen en
aanpassen. Bij een opdracht kan de docent je vragen om zonder AI een
kleine wijziging te maken of uit te leggen waarom een bepaalde regel
nodig is.

> **AI-check:** als AI code voor je maakt, voer die dan niet blind uit.
> Lees de code, voorspel eerst wat er gebeurt, test hem en verander
> minimaal één onderdeel bewust.

------------------------------------------------------------------------

## Opdrachten

> Werk zoveel mogelijk in volgorde. Vanaf opdracht 7 wordt meer
> zelfstandigheid verwacht. Bij de laatste opdrachten is bewust niet
> iedere stap voorgeschreven.

### Opdracht 1 -- Datatypes

Maak vijf variabelen met verschillende datatypes en controleer ze.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 2 -- Operators

Voer met twee waarden minimaal vijf rekenbewerkingen uit.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 3 -- Condities

Maak een beslissing met minimaal vier mogelijke uitkomsten.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 4 -- Logica

Maak één realistisch voorbeeld met `&&`, één met `||` en één met `!`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 5 -- Functies

Schrijf twee functies met parameters en `return`, zonder oude code te
kopiëren.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 6 -- Strings

Pas minimaal vijf stringfuncties toe in één kleine tekstverwerker.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 7 -- GET en POST

Maak twee formulieren en leg uit wanneer je welke methode zou kiezen.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 8 -- Validatie

Maak een formulier dat ontbrekende en ongeldige numerieke invoer apart
afhandelt.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 9 -- Structuur

Gebruik `require_once` voor functies, een include voor een paginadeel en
`REQUEST_METHOD` voor verwerking.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 10 -- Mini-eindopdracht

Bouw in maximaal één lesuur zonder oud project te kopiëren een kleine
reken- of conversieapp. Gebruik minimaal: POST, twee functies, een
conditie, validatie, een include en foutafhandeling. Laat daarna één
wijziging uitvoeren die pas op dat moment door docent of medestudent
wordt bedacht.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

------------------------------------------------------------------------

## Reflectievragen

1.  Welke opdracht kon je zonder hulp maken?
2.  Bij welke opdracht liep je vast en waardoor?
3.  Welke foutmelding of bug heeft je deze week het meest geleerd?
4.  Welke code uit deze week kun je nu zelf uitleggen?
5.  Als je AI hebt gebruikt: waarvoor precies, en welke controle heb je
    zelf uitgevoerd?

------------------------------------------------------------------------

## Meer informatie

-   [PHP Manual](https://www.php.net/manual/en/)
-   [PHP Language Reference](https://www.php.net/manual/en/langref.php)
-   [W3Schools -- PHP Tutorial](https://www.w3schools.com/php/)

------------------------------------------------------------------------

← [Week 09 -- Webcalculator
Project](wdbe_week_09_webcalculator_project.md) \|
[Inhoud](wdbe_week_00_overzicht.md)
