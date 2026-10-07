# Week 08 -- Include / Require & Servervariabelen

← [Week 07 -- Formulieren &
GET/POST](wdbe_week_07_formulieren_get_post.md) \|
[Inhoud](wdbe_week_00_overzicht.md) \| [Week 09 -- Webcalculator
Project](wdbe_week_09_webcalculator_project.md) →

------------------------------------------------------------------------

## Leerdoelen

Studenten kunnen:

-   code hergebruiken met `include` en `require`
-   `include_once` en `require_once` gebruiken
-   requestinformatie uitlezen met `$_SERVER`
-   een pagina opdelen in herbruikbare delen
-   formulierverwerking structureren

------------------------------------------------------------------------

## Theorie

### Include en require

``` php
include 'header.php';
require 'footer.php';
require_once 'functions.php';
```

`include` geeft bij een ontbrekend bestand een waarschuwing en probeert
verder te gaan. `require` veroorzaakt een fatale fout en stopt de
uitvoering. De `_once`-varianten voorkomen dat hetzelfde bestand
meerdere keren wordt ingeladen.

### Servervariabelen

``` php
$_SERVER['REQUEST_METHOD'];
$_SERVER['PHP_SELF'];
$_SERVER['HTTP_USER_AGENT'];
$_SERVER['REMOTE_ADDR'];
```

`$_SERVER` bevat informatie over de server en de huidige HTTP-request.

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

### Opdracht 1 -- Header/footer

Maak `header.php`, `footer.php` en `index.php` en hergebruik header en
footer.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 2 -- Include versus require

Laat bewust een bestand ontbreken en vergelijk het gedrag van `include`
en `require`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 3 -- Once

Probeer hetzelfde functiesbestand twee keer te laden. Vergelijk
`require` met `require_once`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 4 -- Functions

Verplaats minimaal vier functies naar `functions.php`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 5 -- Request method

Toon alleen verwerkingscode wanneer `REQUEST_METHOD` gelijk is aan
`POST`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 6 -- PHP_SELF

Toon `$_SERVER['PHP_SELF']` en leg uit wat de waarde in jouw project
betekent.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 7 -- Serverinfo

Toon vier servervariabelen in een HTML-tabel. Gebruik de pagina alleen
lokaal.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 8 -- Formulier opdelen

Scheid formulier, verwerking en functies logisch over meerdere
bestanden.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 9 -- Calculator refactor

Neem de calculator uit week 7 en verdeel hem over `index.php`,
`inc/functions.php`, `inc/header.php` en `inc/footer.php`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 10 -- Architectuurkeuze

Maak een mini-site met drie pagina's. Bepaal zelf welke onderdelen je
met `include`, `require` of `require_once` laadt en verantwoord iedere
keuze in comments.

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
    include](https://www.php.net/manual/en/function.include.php)
-   [PHP Manual --
    require](https://www.php.net/manual/en/function.require.php)
-   [PHP Manual --
    \$\_SERVER](https://www.php.net/manual/en/reserved.variables.server.php)

------------------------------------------------------------------------

← [Week 07 -- Formulieren &
GET/POST](wdbe_week_07_formulieren_get_post.md) \|
[Inhoud](wdbe_week_00_overzicht.md) \| [Week 09 -- Webcalculator
Project](wdbe_week_09_webcalculator_project.md) →
