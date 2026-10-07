# Week 03 – Operators & Condities

← [Week 02 – Variabelen & Datatypes](wdbe_week_02_variabelen_datatypes.md) | [Inhoud](wdbe_week_00_overzicht.md) | [Week 04 – Debugging & Errors](wdbe_week_04_debugging_errors.md) →

---

## Leerdoelen

Studenten kunnen:

- rekenen met PHP-operators;
- waarden vergelijken;
- `if`, `elseif` en `else` gebruiken;
- voorwaarden combineren met `&&`, `||` en `!`;
- grensgevallen testen;
- **op hoofdlijnen herkennen hoe gegevens uit een HTML-formulier in PHP terechtkomen.**

---

## Theorie

### Operators

| Soort | Operators |
|---|---|
| Rekenen | `+ - * / %` |
| Vergelijken | `== === != !== > < >= <=` |
| Logisch | `&& || !` |

`=` kent een waarde toe. `==` vergelijkt waarden. `===` vergelijkt waarde én type.

### Condities

```php
<?php

$score = 7;

if ($score >= 8)
{
    echo "Goed";
}
elseif ($score >= 5.5)
{
    echo "Voldoende";
}
else
{
    echo "Onvoldoende";
}
```

Voor meerdere voorwaarden:

```php
<?php

$age = 19;
$hasTicket = true;

if ($age >= 18 && $hasTicket === true)
{
    echo "Toegang verleend.";
}
else
{
    echo "Geen toegang.";
}
```

---

## Voorproefje – data uit een formulier

Tot nu toe zet je waarden zelf in PHP:

```php
$firstName = "Sara";
```

Een webapplicatie wordt interessanter wanneer de **gebruiker** een waarde kan invoeren. Daarvoor gebruiken websites HTML-formulieren.

Je hoeft formulieren en `POST` deze week nog niet volledig te begrijpen. In **week 7** behandelen we dit uitgebreid. Voor nu mag je het volgende zien als een eenvoudige keten:

```text
HTML-formulier → gebruiker vult iets in → POST → PHP ontvangt de waarde → PHP verwerkt de waarde
```

### Kant-en-klaar formulier: volledige naam

Kopieer dit complete bestand naar `naam.php` en test het via `localhost`.

```php
<?php

$fullName = "";

if (isset($_POST['firstName']) && isset($_POST['lastName']))
{
    $firstName = $_POST['firstName'];
    $prefix = $_POST['prefix'];
    $lastName = $_POST['lastName'];

    $fullName = $firstName . " " . $prefix . " " . $lastName;
}

?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Naam samenvoegen</title>
</head>
<body>
    <h1>Naam samenvoegen</h1>

    <form method="post">
        <label>Voornaam</label><br>
        <input type="text" name="firstName"><br><br>

        <label>Tussenvoegsel</label><br>
        <input type="text" name="prefix"><br><br>

        <label>Achternaam</label><br>
        <input type="text" name="lastName"><br><br>

        <button type="submit">Maak volledige naam</button>
    </form>

    <?php

    if ($fullName != "")
    {
        echo "<p>Volledige naam: " . $fullName . "</p>";
    }

    ?>
</body>
</html>
```

### Wat hoef je hiervan nu te weten?

Voorlopig alleen dit:

- `name="firstName"` geeft een invoerveld een naam;
- `method="post"` zorgt dat het formulier waarden naar PHP stuurt;
- `$_POST['firstName']` bevat daarna wat de gebruiker heeft ingevuld;
- `isset()` controleert of een waarde daadwerkelijk is meegestuurd;
- daarna zijn het weer gewone PHP-variabelen waarmee je kunt rekenen, vergelijken of tekst samenvoegen.

> Zie `$_POST` deze week gerust als een **doos met waarden uit het formulier**. In week 7 kijken we precies hoe die doos werkt.

---

## AI als hulpmiddel

AI mag je gebruiken als **programmeermate**, niet als vervanging van je eigen denkwerk.

Gebruik AI bijvoorbeeld om:

- een foutmelding te laten uitleggen;
- een stukje code te laten controleren;
- alternatieve oplossingen te vergelijken;
- testgevallen te bedenken;
- uitleg te vragen over code die je nog niet begrijpt.

**Belangrijk:** code die je inlevert moet je zelf kunnen uitleggen en aanpassen.

> **AI-check:** laat AI bij het formulier hierboven eens uitleggen hoe één ingevoerde voornaam uiteindelijk in `$firstName` terechtkomt. Controleer vervolgens zelf of die uitleg overeenkomt met de code.

---

## Opdrachten

### Opdracht 1 – Vier berekeningen

Gebruik twee getallen en toon optellen, aftrekken, vermenigvuldigen en delen.

### Opdracht 2 – Even of oneven

Gebruik `%` om te bepalen of een integer even of oneven is.

### Opdracht 3 – Leeftijd

Toon verschillende berichten voor jonger dan 18, precies 18 en ouder dan 18.

### Opdracht 4 – Cijfer

Maak minimaal vier cijfercategorieën met `if`, `elseif` en `else`.

### Opdracht 5 – Grootste getal

Vergelijk twee getallen en toon het grootste, of meld dat ze gelijk zijn.

### Opdracht 6 – Ticketcontrole

Geef alleen toegang als iemand oud genoeg is én een ticket heeft.

### Opdracht 7 – Naam uit formulier

Gebruik het kant-en-klare formulier uit deze week. Verander de resultaatregel zodat deze bijvoorbeeld toont:

```text
Welkom Sara de Vries!
```

Gebruik concatenatie. Je hoeft het formulier zelf nog niet opnieuw te bouwen.

### Opdracht 8 – Leeftijd uit formulier

Voeg aan het voorbeeld een invoerveld toe:

```html
<input type="number" name="age">
```

Haal de waarde in PHP op uit `$_POST['age']` en toon met een conditie of iemand minderjarig of volwassen is.

### Opdracht 9 – Mini-calculator met formulier

Gebruik het volgende kant-en-klare formulier:

```html
<form method="post">
    <input type="number" step="any" name="number1">
    <input type="number" step="any" name="number2">
    <button type="submit">Bereken</button>
</form>
```

Haal beide waarden met `$_POST` op en toon **tegelijkertijd** de som, het verschil, het product en het quotiënt.

Denk zelf na over wat er gebeurt wanneer `number2` gelijk is aan `0`.

### Opdracht 10 – Kies de bewerking

Breid opdracht 9 uit met deze keuzelijst:

```html
<select name="operation">
    <option value="add">Optellen</option>
    <option value="subtract">Aftrekken</option>
    <option value="multiply">Vermenigvuldigen</option>
    <option value="divide">Delen</option>
</select>
```

Gebruik `if` / `elseif` om slechts **één gekozen berekening** uit te voeren.

**Uitdaging:** zorg dat delen door nul geen PHP-waarschuwing of fout veroorzaakt.

---

## Reflectievragen

1. Wat is het verschil tussen een waarde die je zelf in `$number = 10;` zet en een waarde uit `$_POST`?
2. Waarom wordt een calculator interessanter zodra de getallen uit een formulier komen?
3. Welke rol speelt `if` bij het kiezen van een berekening?
4. Wat moet je controleren voordat je gaat delen?
5. Welke onderdelen van het voorbeeldformulier begrijp je al en welke nog niet?

---

## Meer informatie

- [PHP Manual – Operators](https://www.php.net/manual/en/language.operators.php)
- [PHP Manual – Control Structures](https://www.php.net/manual/en/language.control-structures.php)
- [PHP Manual – $_POST](https://www.php.net/manual/en/reserved.variables.post.php)
- [MDN – HTML forms](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms)

---

← [Week 02 – Variabelen & Datatypes](wdbe_week_02_variabelen_datatypes.md) | [Inhoud](wdbe_week_00_overzicht.md) | [Week 04 – Debugging & Errors](wdbe_week_04_debugging_errors.md) →
