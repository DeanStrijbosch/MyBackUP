# Week 02 -- Variabelen & Datatypes

← [Week 01 -- Introductie Backend & Eerste
PHP](wdbe_week_01_introductie_backend_php.md) \|
[Inhoud](wdbe_week_00_overzicht.md) \| [Week 03 -- Operators &
Condities](wdbe_week_03_operators_condities.md) →

------------------------------------------------------------------------

## Leerdoelen

Studenten kunnen:

-   variabelen maken en gebruiken
-   strings, integers, floats, booleans en `null` herkennen
-   waarden combineren in output
-   concatenatie en interpolatie gebruiken
-   waarden en types inspecteren met `var_dump()`

------------------------------------------------------------------------

## Theorie

### Variabelen

Een PHP-variabele begint met `$`.

``` php
<?php

$name = "John";
$age = 18;
$average = 7.4;
$isStudent = true;
$middleName = null;
```

Variabelen zijn hoofdlettergevoelig: `$name` en `$Name` zijn niet
dezelfde variabele.

### Datatypes

  Type      Voorbeeld
  --------- -----------
  string    `"Hallo"`
  integer   `18`
  float     `7.4`
  boolean   `true`
  null      `null`

Met `var_dump()` zie je zowel de waarde als het datatype.

``` php
<?php

$score = 10;
var_dump($score);
```

### Tekst combineren

Concatenatie:

``` php
echo "Hallo " . $name . "!";
```

Interpolatie:

``` php
echo "Hallo $name!";
```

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

### Opdracht 1 -- Persoonlijke gegevens

Maak variabelen voor naam, leeftijd, klas en favoriete kleur en toon ze
netjes.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 2 -- Vijf datatypes

Maak voorbeelden van `string`, `integer`, `float`, `boolean` en `null`.
Onderzoek ze met `var_dump()`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 3 -- Game character

Maak variabelen voor `hp`, `attack`, `defense`, `level` en `weapon` en
toon een karakterkaart.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 4 -- Filmkaart

Beschrijf een film met minimaal zes variabelen en volledige zinnen.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 5 -- Concatenatie

Bewaar voornaam, tussenvoegsel en achternaam apart en bouw één volledige
naam met `.`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 6 -- Interpolatie

Maak een korte introductietekst waarin minimaal vier variabelen
rechtstreeks in dubbele quotes worden gebruikt.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 7 -- Webshopproduct

Bewaar productnaam, prijs, voorraad en beschikbaarheid met passende
datatypes. Toon ook de types tijdens het testen.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 8 -- Waarde verandert

Maak `$score = 10`, toon hem, verander hem naar `25` en toon opnieuw.
Leg in comments uit wat er gebeurt.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 9 -- Typevoorspeller

Maak acht verschillende waarden. Schrijf vóór iedere `var_dump()` in een
comment welk datatype je verwacht. Controleer daarna je voorspellingen.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 10 -- Datamodelletje

Bedenk zelf een object uit de echte wereld --- bijvoorbeeld fiets, game,
telefoon of huisdier --- en beschrijf het met minimaal tien variabelen.
Kies bewust passende datatypes.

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

-   [PHP Manual --
    Variables](https://www.php.net/manual/en/language.variables.php)
-   [PHP Manual --
    Types](https://www.php.net/manual/en/language.types.php)
-   [PHP Manual --
    var_dump](https://www.php.net/manual/en/function.var-dump.php)

------------------------------------------------------------------------

← [Week 01 -- Introductie Backend & Eerste
PHP](wdbe_week_01_introductie_backend_php.md) \|
[Inhoud](wdbe_week_00_overzicht.md) \| [Week 03 -- Operators &
Condities](wdbe_week_03_operators_condities.md) →
