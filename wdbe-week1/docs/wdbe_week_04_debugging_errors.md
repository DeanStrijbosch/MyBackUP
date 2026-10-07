# Week 04 – Debugging & Errors

← [Week 03 – Operators & Condities](wdbe_week_03_operators_condities.md) | [Inhoud](wdbe_week_00_overzicht.md) | [Week 05 – Functies & standaard PHP-functies](wdbe_week_05_functies_en_standaard_php.md) →

---

## Leerdoelen

Studenten kunnen:

- PHP-foutmeldingen lezen;
- syntax- en runtimeproblemen herkennen;
- `var_dump()` en `print_r()` inzetten;
- fouten systematisch isoleren;
- **formulierwaarden onderzoeken met `var_dump($_POST)`;**
- eenvoudige ontbrekende of ongeldige invoer herkennen;
- een debuggingstrategie verwoorden.

---

## Theorie

### Debugging

Debugging betekent een fout vinden, begrijpen, oplossen en opnieuw testen.

Veel voorkomende problemen zijn een ontbrekende `;`, een vergeten accolade, een typefout in een variabelenaam of een variabele die nog niet bestaat.

Tijdens ontwikkeling kun je foutmeldingen zichtbaar maken:

```php
<?php

ini_set('display_errors', '1');
error_reporting(E_ALL);
```

### Waarden onderzoeken

```php
var_dump($value);
print_r($array);
```

### Vaste aanpak

1. Lees de hele foutmelding.
2. Kijk naar fouttype, bestand en regelnummer.
3. Bekijk ook de regels vlak vóór de genoemde regel.
4. Controleer namen, quotes, haakjes en puntkomma's.
5. Inspecteer waarden met `var_dump()`.
6. Verander één ding tegelijk.
7. Test opnieuw.

---

## Debugging van een formulier

Vorige week heb je voor het eerst een kant-en-klaar formulier gebruikt. Dat geeft een extra soort probleem: **wat heeft de browser eigenlijk naar PHP gestuurd?**

Tijdens het ontwikkelen kun je tijdelijk de hele POST-inhoud bekijken:

```php
<?php

var_dump($_POST);
```

Bij een formulier zoals:

```html
<form method="post">
    <input type="text" name="firstName">
    <input type="text" name="lastName">
    <button type="submit">Verstuur</button>
</form>
```

kun je na verzenden bijvoorbeeld iets zien als:

```text
array(2) {
    ["firstName"]=> string(4) "Sara"
    ["lastName"]=> string(5) "Vries"
}
```

Dat is buitengewoon handig bij debugging: je ziet exact **welke veldnamen en waarden** PHP heeft ontvangen.

### Een veld bestaat misschien nog niet

Wanneer je een pagina voor de eerste keer opent, is het formulier nog niet verzonden. Daarom kan dit problemen geven:

```php
$firstName = $_POST['firstName'];
```

Gebruik voorlopig:

```php
if (isset($_POST['firstName']))
{
    $firstName = $_POST['firstName'];
}
```

In week 7 bouwen we dit verder uit tot nette formulierverwerking en validatie.

### Invoer is niet automatisch bruikbaar

Een invoerveld kan leeg zijn of onverwachte data bevatten. Bij rekenen is dit belangrijk.

```php
if (isset($_POST['number']) && is_numeric($_POST['number']))
{
    $number = $_POST['number'];
    echo $number * 2;
}
else
{
    echo "Vul een geldig getal in.";
}
```

Dit is meteen een belangrijk programmeerprincipe:

> **Vertrouw gebruikersinvoer nooit zomaar. Controleer eerst, verwerk daarna.**

---

## AI als hulpmiddel

AI is bij debugging vooral nuttig wanneer je niet alleen vraagt *"fix mijn code"*, maar bijvoorbeeld:

- *Welke drie oorzaken kunnen deze foutmelding veroorzaken?*
- *Welke waarde moet ik met `var_dump()` bekijken?*
- *Geef één hint, maar nog niet de oplossing.*
- *Bedenk vijf invoerwaarden waarmee ik dit formulier kan proberen kapot te maken.*

Zo blijft het denkwerk bij jou.

---

## Opdrachten

### Opdracht 1 – Twee bugs

Herstel `$name = "Tom"` zonder puntkomma en een daaropvolgende `echo $naam;`. Benoem beide fouten.

### Opdracht 2 – Puntkomma

Maak vijf regels geldige PHP, verwijder bewust één puntkomma en gebruik de foutmelding om hem terug te vinden.

### Opdracht 3 – Quotes

Maak bewust een niet-afgesloten string. Noteer fouttype en regelnummer en herstel hem.

### Opdracht 4 – Undefined variable

Gebruik bewust een niet-bestaande variabele, lees de melding en herstel de oorzaak.

### Opdracht 5 – Wat zit er in POST?

Gebruik het naamformulier uit week 3. Zet tijdelijk bovenaan:

```php
var_dump($_POST);
```

Test minimaal deze situaties:

- pagina voor de eerste keer openen;
- alle velden invullen;
- tussenvoegsel leeg laten;
- achternaam leeg laten.

Noteer wat er verandert in `$_POST`.

### Opdracht 6 – Foute veldnaam

Verander in HTML bewust:

```html
name="firstName"
```

naar:

```html
name="firstname"
```

maar laat PHP nog zoeken naar `$_POST['firstName']`.

Gebruik `var_dump($_POST)` om de fout te vinden en herstel hem.

### Opdracht 7 – Calculator kapotmaken

Gebruik de mini-calculator uit week 3. Test onder andere:

- beide velden leeg;
- één veld leeg;
- `0` als tweede getal;
- negatieve getallen;
- decimalen.

Maak een tabel met: **test – verwacht – werkelijk – opgelost?**

### Opdracht 8 – Geldig getal

Voeg `isset()` en `is_numeric()` toe aan de calculator zodat er alleen wordt gerekend wanneer beide waarden bestaan en numeriek zijn.

Toon anders:

```text
Vul twee geldige getallen in.
```

### Opdracht 9 – Delen door nul debuggen

Maak bewust een versie die probeert te delen door nul. Bekijk wat PHP meldt. Pas daarna je conditie aan zodat de berekening niet wordt uitgevoerd wanneer de deler `0` is.

### Opdracht 10 – Bug hunt

Laat een medestudent of AI vijf fouten aanbrengen in een kopie van je formulier/calculator. Je mag niet vooraf weten welke fouten zijn aangebracht.

Los ze systematisch op en noteer per bug:

1. symptoom;
2. gebruikte debugmethode;
3. oorzaak;
4. oplossing.

---

## Reflectievragen

1. Waarom is `var_dump($_POST)` handig?
2. Waarom bestaat `$_POST['firstName']` niet altijd?
3. Wat is het verschil tussen een programmeerfout en ongeldige gebruikersinvoer?
4. Waarom moet een calculator meer testgevallen hebben dan alleen `5 + 3`?
5. Welke vaste debugstappen wil je voortaan gebruiken?

---

## Meer informatie

- [PHP Manual – Errors](https://www.php.net/manual/en/language.errors.php)
- [PHP Manual – error_reporting](https://www.php.net/manual/en/function.error-reporting.php)
- [PHP Manual – var_dump](https://www.php.net/manual/en/function.var-dump.php)
- [PHP Manual – isset](https://www.php.net/manual/en/function.isset.php)
- [PHP Manual – is_numeric](https://www.php.net/manual/en/function.is-numeric.php)

---

← [Week 03 – Operators & Condities](wdbe_week_03_operators_condities.md) | [Inhoud](wdbe_week_00_overzicht.md) | [Week 05 – Functies & standaard PHP-functies](wdbe_week_05_functies_en_standaard_php.md) →
