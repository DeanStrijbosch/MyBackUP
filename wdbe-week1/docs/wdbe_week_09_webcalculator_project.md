# Week 09 -- Webcalculator Project

← [Week 08 -- Include / Require &
Servervariabelen](wdbe_week_08_include_require_servervariabelen.md) \|
[Inhoud](wdbe_week_00_overzicht.md) \| [Week 10 --
Recap](wdbe_week_10_recap.md) →

------------------------------------------------------------------------

## Leerdoelen

Studenten kunnen:

-   frontend en backend verbinden
-   POST-data valideren en verwerken
-   rekenlogica in functies organiseren
-   includes gebruiken voor structuur
-   een applicatie systematisch testen

------------------------------------------------------------------------

## Theorie

### Integratieproject

In deze week combineer je de voorgaande onderwerpen in één
webcalculator. De kern is niet alleen dat de calculator **werkt**, maar
dat je kunt uitleggen waarom hij werkt en hoe je fouten voorkomt.

Aanbevolen structuur:

``` text
calculator/
├── index.php
├── css/
│   └── style.css
└── inc/
    ├── functions.php
    ├── header.php
    └── footer.php
```

De calculator ondersteunt minimaal `+`, `-`, `*` en `/`. Voeg daarna
passende extra bewerkingen toe, bijvoorbeeld `pow()`, `sqrt()`,
`round()`, `floor()` en `ceil()`.

Gebruik POST, valideer invoer en voorkom delen door nul.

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

### Opdracht 1 -- Projectstructuur

Maak de projectstructuur en zorg dat `index.php` zonder fouten opent.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 2 -- Formulier

Bouw twee getalvelden, een bewerkingskeuze, berekenknop en
resetmogelijkheid.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 3 -- Basisbewerkingen

Implementeer de vier basisbewerkingen als functies.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 4 -- Extra functies

Voeg minimaal drie extra rekenbewerkingen toe met PHP-standaardfuncties.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 5 -- Request

Verwerk alleen wanneer de pagina via POST is verzonden.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 6 -- Validatie

Controleer ontbrekende velden en numerieke waarden vóór je rekent.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 7 -- Foutafhandeling

Vang delen door nul en een onbekende bewerking af.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 8 -- Presentatie

Toon een volledige resultaatzin en behoud waar zinvol de ingevoerde
waarden in het formulier.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 9 -- Refactor

Controleer op dubbele code. Verplaats herbruikbare logica naar functies
en paginadelen naar includes.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 10 -- Black-box challenge

Laat een medestudent of AI minimaal vijftien testgevallen bedenken
zonder jouw code te zien. Voer ze uit, registreer verwachte en
werkelijke uitkomst en herstel gevonden fouten. Je moet iedere wijziging
mondeling kunnen toelichten.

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
    Forms](https://www.php.net/manual/en/tutorial.forms.php)
-   [PHP Manual -- Math
    functions](https://www.php.net/manual/en/ref.math.php)
-   [PHP Manual --
    require_once](https://www.php.net/manual/en/function.require-once.php)
-   [PHP Manual -- Filter
    functions](https://www.php.net/manual/en/ref.filter.php)

------------------------------------------------------------------------

← [Week 08 -- Include / Require &
Servervariabelen](wdbe_week_08_include_require_servervariabelen.md) \|
[Inhoud](wdbe_week_00_overzicht.md) \| [Week 10 --
Recap](wdbe_week_10_recap.md) →
