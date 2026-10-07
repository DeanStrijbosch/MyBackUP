# Week 01 -- Introductie Backend & Eerste PHP

← [Week 00 -- Overzicht](wdbe_week_00_overzicht.md) \|
[Inhoud](wdbe_week_00_overzicht.md) \| [Week 02 -- Variabelen &
Datatypes](wdbe_week_02_variabelen_datatypes.md) →

------------------------------------------------------------------------

## Leerdoelen

Studenten kunnen:

-   uitleggen wat backend development is
-   een lokale webserver met XAMPP gebruiken
-   een PHP-bestand via `localhost` openen
-   output tonen met `echo`
-   PHP en HTML combineren

------------------------------------------------------------------------

## Theorie

### Wat is backend?

Frontend is wat de gebruiker in de browser ziet en bedient. Backend is
de code die op de server wordt uitgevoerd. De browser vraagt een pagina
op, de server voert PHP uit en stuurt het resultaat --- meestal HTML ---
terug.

Voorbeelden van backendtaken zijn formuliergegevens verwerken,
berekeningen uitvoeren, inloggen en gegevens uit een database ophalen.

### PHP lokaal uitvoeren

Bij XAMPP plaats je projecten bijvoorbeeld in:

``` text
C:\xampp\htdocs\wdbe-week1\
```

Open `index.php` vervolgens via:

``` text
http://localhost/wdbe-week1/
```

Dubbelklikken op een `.php`-bestand is niet voldoende: PHP moet door de
webserver worden uitgevoerd.

### Eerste PHP

``` php
<?php

echo "Hello World!";
```

PHP kan ook HTML genereren:

``` php
<?php

echo "<h1>Welkom</h1>";
echo "<p>Dit is mijn eerste PHP-pagina.</p>";
```

Bij een bestand dat uitsluitend PHP bevat, laten we de afsluitende `?>`
meestal weg.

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

### Opdracht 1 -- Hello PHP

Maak `index.php` en toon `Hello PHP!` met `echo`. Open de pagina via
`localhost`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 2 -- Mijn eerste pagina

Toon je naam, opleiding, klas en hobby met minimaal vier
`echo`-statements.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 3 -- HTML genereren

Genereer vanuit PHP een `<h1>`, twee paragrafen en een horizontale lijn.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 4 -- PHP tussen HTML

Maak een gewone HTML-pagina met op twee plaatsen een PHP-blok.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 5 -- Comments

Voeg minimaal vijf zinvolle `//`-comments toe die uitleggen wat de
eerstvolgende code doet.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 6 -- Favorieten

Toon een titel en een lijst met vijf favoriete dingen. Laat PHP de
`<li>`-elementen genereren.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 7 -- Tijdlijn

Maak een eenvoudige schooldag met minimaal zes tijdstippen en
activiteiten. Gebruik PHP-output voor de inhoud.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 8 -- Frontend of backend?

Bedenk acht taken van een website en toon per taak of die vooral
frontend of backend is. Licht twee twijfelgevallen toe.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 9 -- Broncodeonderzoek

Maak PHP dat HTML genereert. Bekijk daarna **Paginabron weergeven** in
de browser. Noteer welke PHP-code de browser nog kan zien en verklaar
waarom.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 10 -- Zonder kopiëren

Sluit je eerdere bestanden. Bouw uit je hoofd een kleine profielpagina
met gewone HTML én PHP. Voeg daarna één eigen uitbreiding toe.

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

-   [PHP Manual -- Getting
    Started](https://www.php.net/manual/en/getting-started.php)
-   [PHP Manual -- Basic
    syntax](https://www.php.net/manual/en/language.basic-syntax.php)
-   [W3Schools -- PHP
    Introduction](https://www.w3schools.com/php/php_intro.asp)

------------------------------------------------------------------------

← [Week 00 -- Overzicht](wdbe_week_00_overzicht.md) \|
[Inhoud](wdbe_week_00_overzicht.md) \| [Week 02 -- Variabelen &
Datatypes](wdbe_week_02_variabelen_datatypes.md) →
