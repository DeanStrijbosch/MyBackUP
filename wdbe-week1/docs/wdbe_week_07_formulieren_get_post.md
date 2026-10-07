# Week 07 -- Formulieren & GET/POST

← [Week 06 -- Strings &
Tekstfuncties](wdbe_week_06_strings_tekstfuncties.md) \|
[Inhoud](wdbe_week_00_overzicht.md) \| [Week 08 -- Include / Require &
Servervariabelen](wdbe_week_08_include_require_servervariabelen.md) →

------------------------------------------------------------------------

## Leerdoelen

Studenten kunnen:

-   HTML-formulieren maken
-   data ophalen met `$_GET` en `$_POST`
-   controleren of velden bestaan
-   numerieke invoer valideren
-   duidelijke foutmeldingen tonen

------------------------------------------------------------------------

## Theorie

### Formulieren

``` html
<form action="" method="post">
    <input type="text" name="number1">
    <button type="submit">Verstuur</button>
</form>
```

Bij `GET` verschijnen waarden in de URL. Bij `POST` worden waarden in de
request body verzonden. Dat maakt POST niet automatisch veilig: invoer
blijft onbetrouwbare gebruikersdata en moet gecontroleerd worden.

``` php
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    if (isset($_POST['number1']) && is_numeric($_POST['number1']))
    {
        $number1 = $_POST['number1'];
    }
}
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

### Opdracht 1 -- Naamformulier

Stuur een naam via POST en toon na verzenden een begroeting.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 2 -- GET

Maak een zoekformulier met GET. Zoek de ingevoerde waarde terug in de
URL.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 3 -- GET versus POST

Maak hetzelfde formulier met POST en beschrijf minimaal twee zichtbare
verschillen.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 4 -- Som

Stuur twee getallen via POST en toon de som.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 5 -- Validatie

Controleer eerst of beide velden bestaan en daarna of beide waarden
numeriek zijn.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 6 -- Operator

Voeg een `<select>` toe voor `+`, `-`, `*` en `/`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 7 -- Nul

Voorkom delen door nul en toon een begrijpelijke melding.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 8 -- Radiobuttons

Laat de gebruiker met radiobuttons kiezen tussen `sqrt()`, `round()`,
`floor()` en `ceil()`.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 9 -- Fouten per veld

Maak afzonderlijke foutmeldingen voor ontbrekende en ongeldige waarden.
De gebruiker moet kunnen zien welk veld fout is.

**Klaar als:** je code werkt, je minimaal één relevante test hebt
uitgevoerd en je de kern van je oplossing kunt uitleggen.

### Opdracht 10 -- Robuust formulier

Bouw een calculator op één pagina. Test lege strings, spaties, `0`,
negatieve waarden, decimalen, letters en een onverwachte operator.
Noteer minimaal tien testgevallen.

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
-   [PHP Manual --
    \$\_GET](https://www.php.net/manual/en/reserved.variables.get.php)
-   [PHP Manual --
    \$\_POST](https://www.php.net/manual/en/reserved.variables.post.php)
-   [MDN -- Web
    forms](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms)

------------------------------------------------------------------------

← [Week 06 -- Strings &
Tekstfuncties](wdbe_week_06_strings_tekstfuncties.md) \|
[Inhoud](wdbe_week_00_overzicht.md) \| [Week 08 -- Include / Require &
Servervariabelen](wdbe_week_08_include_require_servervariabelen.md) →
