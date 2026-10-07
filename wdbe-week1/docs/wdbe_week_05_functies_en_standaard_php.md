# Week 05 – Functies, rekenfuncties & eerste converters

← [Week 04 – Debugging & Errors](wdbe_week_04_debugging_errors.md) | [Inhoud](wdbe_week_00_overzicht.md) | [Week 06 – Strings & Tekstfuncties](wdbe_week_06_strings_tekstfuncties.md) →

---

## Leerdoelen

Studenten kunnen:

- eigen functies schrijven;
- parameters gebruiken;
- waarden teruggeven met `return`;
- standaard rekenfuncties gebruiken;
- input controleren met `isset()` en `is_numeric()`;
- **eenvoudige conversies als functie schrijven;**
- **een eerder gegeven formulier koppelen aan een eigen functie.**

---

## Theorie

### Eigen functies

```php
<?php

function greet($name)
{
    return "Hallo " . $name . "!";
}

echo greet("Lisa");
```

Een functie kan parameters ontvangen en met `return` een resultaat teruggeven.

### Handige standaardfuncties

| Functie | Betekenis |
|---|---|
| `sqrt($x)` | vierkantswortel |
| `pow($x, $y)` | macht |
| `round($x)` | afronden |
| `floor($x)` | naar beneden afronden |
| `ceil($x)` | naar boven afronden |
| `is_numeric($x)` | controleren op numerieke waarde |
| `isset($x)` | controleren of een variabele bestaat en niet `null` is |

### Machtsverheffen en worteltrekken

```php
<?php

$result = pow(2, 5);
echo $result; // 32
```

```php
<?php

$result = sqrt(81);
echo $result; // 9
```

Dat zijn precies de soort bewerkingen die later in de webcalculator terechtkomen.

---

## Van berekening naar converter

Een converter is eigenlijk gewoon een berekening met een duidelijke betekenis.

### Kilometer naar miles

Voor oefeningen gebruiken we:

```text
1 kilometer ≈ 0.621371 miles
```

```php
<?php

function kmToMiles($kilometers)
{
    return $kilometers * 0.621371;
}
```

Andersom:

```php
<?php

function milesToKm($miles)
{
    return $miles / 0.621371;
}
```

### Celsius en Fahrenheit

```php
<?php

function celsiusToFahrenheit($celsius)
{
    return ($celsius * 9 / 5) + 32;
}

function fahrenheitToCelsius($fahrenheit)
{
    return ($fahrenheit - 32) * 5 / 9;
}
```

### Euro en dollar

Voor programmeeroefeningen mag je met een **vaste oefenkoers** werken, bijvoorbeeld:

```php
$euroDollarRate = 1.10;
```

```php
<?php

function euroToDollar($euros, $rate)
{
    return $euros * $rate;
}

function dollarToEuro($dollars, $rate)
{
    return $dollars / $rate;
}
```

> Dit is een **programmeeroefening**, geen actuele valutacalculator. Een echte wisselkoers verandert voortdurend en zou later uit een externe bron of API kunnen komen.

### Andere geschikte converters

Je kunt hetzelfde principe gebruiken voor bijvoorbeeld:

- centimeters ↔ inches;
- kilogram ↔ pounds;
- liters ↔ gallons;
- minuten ↔ uren;
- vierkante meters ↔ vierkante feet;
- Celsius ↔ Fahrenheit.

Hiermee begint de eindcalculator steeds meer op een kleine **multi-tool** te lijken.

---

## Een functie koppelen aan een formulier

Gebruik voorlopig gerust opnieuw een gegeven HTML-formulier. Bijvoorbeeld:

```html
<form method="post">
    <label>Waarde</label>
    <input type="number" step="any" name="value">

    <select name="conversion">
        <option value="kmToMiles">km naar miles</option>
        <option value="milesToKm">miles naar km</option>
    </select>

    <button type="submit">Converteren</button>
</form>
```

De keuze uit de `<select>` kun je met een conditie koppelen aan de juiste functie:

```php
<?php

if (isset($_POST['value']) && isset($_POST['conversion']))
{
    $value = $_POST['value'];
    $conversion = $_POST['conversion'];

    if (is_numeric($value))
    {
        if ($conversion == "kmToMiles")
        {
            echo kmToMiles($value);
        }
        elseif ($conversion == "milesToKm")
        {
            echo milesToKm($value);
        }
    }
}
```

Je ziet hier de leerlijn samenkomen:

```text
variabele → operator → conditie → formulierwaarde → controle → functie → resultaat
```

---

## AI als hulpmiddel

Converters zijn aantrekkelijk om door AI te laten genereren. Gebruik dat juist om je begrip te testen.

Voorbeeld:

1. schrijf zelf `kmToMiles()`;
2. vraag AI om drie goede testwaarden;
3. bereken één testwaarde handmatig;
4. vergelijk met je PHP-resultaat;
5. laat AI daarna een **andere converterformule uitleggen**, maar schrijf de functie zelf.

> Wanneer je een formule van AI overneemt, moet je óók controleren of de formule klopt. Code kan syntactisch perfect zijn en toch inhoudelijk een verkeerde berekening uitvoeren.

---

## Opdrachten

### Opdracht 1 – Square

Maak `square($number)` en geef het kwadraat terug.

### Opdracht 2 – Vier rekenfuncties

Maak losse functies voor:

- optellen;
- aftrekken;
- vermenigvuldigen;
- delen.

Voorkom bij delen een deler van `0`.

### Opdracht 3 – Macht en wortel

Maak:

```php
power($number, $exponent)
```

en:

```php
squareRoot($number)
```

Gebruik in de functies `pow()` en `sqrt()`.

### Opdracht 4 – Kilometer naar miles

Maak `kmToMiles($kilometers)`. Rond het resultaat af op twee decimalen met `round()`.

Test minimaal `1`, `10`, `100` en `0` kilometer.

### Opdracht 5 – Miles naar kilometer

Maak `milesToKm($miles)` en controleer of ongeveer geldt:

```text
10 km → miles → km ≈ 10 km
```

Waarom kan er een klein afrondingsverschil ontstaan?

### Opdracht 6 – Temperatuur

Maak functies voor Celsius ↔ Fahrenheit. Test bekende waarden, bijvoorbeeld het vriespunt en kookpunt van water.

### Opdracht 7 – Valuta met oefenkoers

Maak functies euro ↔ dollar. Geef de wisselkoers als tweede parameter mee.

Test daarna wat er gebeurt wanneer je de koers verandert van `1.10` naar `1.25`.

### Opdracht 8 – Converter met formulier

Gebruik het gegeven formulier voor km ↔ miles. Koppel de formulierkeuze aan je eigen functies.

Toon bijvoorbeeld:

```text
10 km is ongeveer 6.21 miles.
```

### Opdracht 9 – Multi-converter

Breid de keuzelijst uit met **minimaal vier conversies**. Bijvoorbeeld:

- km → miles;
- miles → km;
- Celsius → Fahrenheit;
- Fahrenheit → Celsius.

Iedere conversie moet via een **eigen functie** worden uitgevoerd.

### Opdracht 10 – Calculator-engine

Maak een begin van de uiteindelijke calculator met één formulier en minimaal deze bewerkingen:

- optellen;
- aftrekken;
- vermenigvuldigen;
- delen;
- machtsverheffen;
- worteltrekken;
- km → miles;
- miles → km.

Het hoeft nog niet mooi te zijn. Het doel is dat de **PHP-logica** werkt.

**Uitdaging:** voeg zelf twee extra converters toe waarvan je eerst de formule moet opzoeken en controleren.

---

## Reflectievragen

1. Waarom is `kmToMiles()` beter dan de formule steeds opnieuw uitschrijven?
2. Wat is het verschil tussen een parameter en een formulierwaarde?
3. Waarom geef je de wisselkoers liever als parameter mee dan hem overal hardcoded te herhalen?
4. Welke calculatorbewerkingen hebben één invoerwaarde nodig en welke twee?
5. Hoe zou dat verschil later invloed kunnen hebben op het HTML-formulier?

---

## Meer informatie

- [PHP Manual – User-defined functions](https://www.php.net/manual/en/functions.user-defined.php)
- [PHP Manual – Math functions](https://www.php.net/manual/en/ref.math.php)
- [PHP Manual – pow](https://www.php.net/manual/en/function.pow.php)
- [PHP Manual – sqrt](https://www.php.net/manual/en/function.sqrt.php)
- [PHP Manual – round](https://www.php.net/manual/en/function.round.php)
- [PHP Manual – is_numeric](https://www.php.net/manual/en/function.is-numeric.php)

---

← [Week 04 – Debugging & Errors](wdbe_week_04_debugging_errors.md) | [Inhoud](wdbe_week_00_overzicht.md) | [Week 06 – Strings & Tekstfuncties](wdbe_week_06_strings_tekstfuncties.md) →
