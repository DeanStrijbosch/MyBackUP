# Week 06 -- Strings & Tekstfuncties

← [Week 05 -- Functies & standaard
PHP-functies](wdbe_week_05_functies_en_standaard_php.md) \|
[Inhoud](wdbe_week_00_overzicht.md) \| [Week 07 -- Formulieren &
GET/POST](wdbe_week_07_formulieren_get_post.md) →

------------------------------------------------------------------------

## Leerdoelen

Studenten kunnen:

-   strings bewerken met standaardfuncties
-   tekstlengte bepalen
-   tekst zoeken en vervangen
-   tekst splitsen en samenvoegen
-   stringfuncties combineren in eigen functies

------------------------------------------------------------------------

## Theorie

### Strings

Een string is tekst tussen quotes.

``` php
$text = "Hallo wereld";
```

Veelgebruikte functies:

  Functie           Doel
  ----------------- -------------------------------
  `strlen()`        lengte
  `strtoupper()`    hoofdletters
  `strtolower()`    kleine letters
  `substr()`        deel van tekst
  `str_replace()`   zoeken/vervangen
  `strpos()`        positie zoeken
  `trim()`          buitenste spaties verwijderen
  `explode()`       string naar array
  `implode()`       array naar string

Let op: `strpos()` kan positie `0` teruggeven. Test daarom zorgvuldig
wanneer je controleert of tekst gevonden is.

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

### Opdracht 1 -- Lengte

Maak drie strings en toon hun lengte met `strlen()`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 2 -- Hoofdletters

Toon dezelfde tekst in hoofdletters en kleine letters.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 3 -- Trim

Vergelijk een string met extra spaties vóór en na `trim()`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 4 -- Substring

Haal drie verschillende delen uit één zin met `substr()`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 5 -- Zoeken

Zoek met `strpos()` naar een woord dat voorkomt en een woord dat niet
voorkomt.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 6 -- Positie nul

Maak een string waarbij het gezochte woord helemaal vooraan staat.
Onderzoek waarom `strpos()` dan `0` retourneert en waarom `0` niet
hetzelfde is als `false`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 7 -- Vervangen

Vervang met `str_replace()` meerdere voorkomens van een woord.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 8 -- Explode/implode

Splits een kommagescheiden lijst naar een array en voeg hem daarna samen
met `|`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 9 -- Opschonen

Maak een functie die gebruikersinput trimt en vervolgens een nette
resultaattekst maakt.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 10 -- Tekstpipeline

Maak `formatResult($text)` waarin minimaal vier stringbewerkingen na
elkaar plaatsvinden. Test met lege tekst, extra spaties en verschillende
hoofdletters.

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
    Strings](https://www.php.net/manual/en/language.types.string.php)
-   [PHP Manual -- String
    functions](https://www.php.net/manual/en/ref.strings.php)
-   [W3Schools -- PHP
    Strings](https://www.w3schools.com/php/php_string.asp)

------------------------------------------------------------------------

← [Week 05 -- Functies & standaard
PHP-functies](wdbe_week_05_functies_en_standaard_php.md) \|
[Inhoud](wdbe_week_00_overzicht.md) \| [Week 07 -- Formulieren &
GET/POST](wdbe_week_07_formulieren_get_post.md) →
