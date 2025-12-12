# Reflectieverslag MVC CRUD-applicatie

## Technische keuzes en aanpak

### Architectuurkeuzes

Voor deze opdracht heb ik gekozen voor een strikte implementatie van het **Model-View-Controller (MVC) design pattern**. Dit patroon scheidt de applicatielogica in drie lagen:

1. **Model (Article.php)**: Verantwoordelijk voor alle databaseinteracties en business logic. Het Article-model bevat methoden voor alle CRUD-operaties (Create, Read, Update, Delete) en communiceert direct met de database via PDO.

2. **View (views/article/)**: Bevat alle HTML-presentatielogica. De views zijn zuivere presentatielagen die data ontvangen van de controller en deze tonen aan de gebruiker. Ik heb gekozen voor drie aparte views:
   - `index.php`: Toont alle artikelen in een tabel
   - `create.php`: Formulier voor nieuwe artikelen
   - `edit.php`: Formulier voor het bewerken van bestaande artikelen

3. **Controller (ArticleController.php)**: Fungeert als tussenpersoon tussen Model en View. De controller ontvangt gebruikersinput, roept de juiste model-methoden aan en stuurt data door naar de view.

### Database-implementatie

Ik heb gekozen voor **PDO (PHP Data Objects)** in plaats van mysqli omdat:
- PDO database-agnostisch is (werkt met meerdere databases)
- PDO prepared statements ondersteunt voor betere beveiliging tegen SQL-injectie
- PDO een objectgeoriënteerde interface biedt die goed past bij het MVC-patroon

De Database-klasse gebruikt het **Singleton-patroon** concept waarbij één database-connectie wordt hergebruikt door de hele applicatie.

### Routing-systeem

Het routing-systeem in `index.php` is bewust simpel gehouden met een switch-statement. Voor een kleine applicatie is dit voldoende. De routing werkt via URL-parameters:
- `?action=index` → Toon alle artikelen
- `?action=create` → Toon formulier voor nieuw artikel
- `?action=store` → Sla nieuw artikel op
- `?action=edit&id=X` → Bewerk artikel met ID X
- `?action=update` → Update artikel in database
- `?action=delete&id=X` → Verwijder artikel met ID X

### Beveiligingsmaatregelen

- **HTML sanitization**: Alle user input wordt gefilterd met `htmlspecialchars()` en `strip_tags()`
- **Prepared statements**: PDO prepared statements voorkomen SQL-injectie
- **Delete confirmation**: JavaScript confirm() voorkomt onbedoeld verwijderen
- **Error handling**: Try-catch blocks vangen database-fouten op

## Fouten en oplossingen per versie

### Versie 1.0 - Initiële opzet en database connectie

**Probleem 1**: Database connectie werkte niet vanwege foutieve charset-instelling.
```php
// Fout: $this->conn->exec("set names utf8mb4");
// Oplossing:
$this->conn->exec("set names utf8");
```
Dit loste karakterencodering-problemen op bij het opslaan van speciale tekens.

**Probleem 2**: Require_once paden klopten niet vanwege relatieve padverwijzingen.
```php
// Fout: require_once 'config/Database.php';
// Oplossing:
require_once __DIR__ . '/../config/Database.php';
```
Het gebruik van `__DIR__` zorgt ervoor dat paden altijd correct zijn, ongeacht vanuit welke map het script wordt aangeroepen.

### Versie 1.1 - Model implementatie

**Probleem 3**: De `readOne()` methode returneerde niet correct bij niet-gevonden artikelen.
```php
// Fout: geen return false statement
// Oplossing: if ($row) { ... return true; } return false;
```
Dit voorkomt errors wanneer een niet-bestaand artikel wordt opgevraagd.

**Probleem 4**: PDO bind-parameters waren inconsistent tussen `bindParam` en `:placeholder`.
```php
// Aanvankelijk gebruikte ik soms $stmt->bindParam(1, $var) en soms bindParam(':name', $var)
// Oplossing: Consequent named placeholders gebruiken voor betere leesbaarheid
```

### Versie 1.2 - Controller en routing

**Probleem 5**: POST-data werd niet correct verwerkt na form submission.
```php
// Fout: Geen redirect na succesvolle actie, waardoor refresh de data opnieuw verzond
// Oplossing: Header redirects toegevoegd na elke POST-actie (Post-Redirect-Get pattern)
header("Location: index.php?message=created");
exit();
```

**Probleem 6**: Error messages werden niet getoond aan de gebruiker.
```php
// Oplossing: GET-parameters toegevoegd voor succes/error berichten
// En conditionele weergave in views met <?php if (isset($_GET['message'])): ?>
```

### Versie 1.3 - Views en user interface

**Probleem 7**: Delete-actie verwijderde direct zonder bevestiging.
```html
<!-- Oplossing: JavaScript confirmation toegevoegd -->
<a href="..." onclick="return confirm('Are you sure?')">Delete</a>
```

**Probleem 8**: Datum formatting was niet gebruiksvriendelijk (YYYY-MM-DD HH:MM:SS).
```php
// Oplossing: PHP date() functie toegepast
<?php echo date('d-m-Y H:i', strtotime($article['created_at'])); ?>
```

### Versie 2.0 - CSS en final touches

**Probleem 9**: Tabel was niet responsive en er was geen duidelijke visual feedback.
```css
/* Oplossing: CSS toegevoegd voor hover effects en responsive design */
tr:hover { background: #f5f5f5; }
```

**Probleem 10**: Success/error messages verdwenen niet na refresh.
```php
// Opmerking: Dit is acceptabel voor deze eenvoudige applicatie
// In productie zou je session-based flash messages gebruiken
```

## Leerpunten

### 1. MVC-architectuur
Het consequent toepassen van MVC maakt de code veel overzichtelijker en onderhoudbaar. Elke laag heeft een duidelijke verantwoordelijkheid en kan onafhankelijk worden aangepast.

### 2. PDO en prepared statements
Het werken met PDO prepared statements is veiliger dan string concatenation. Named placeholders maken de code leesbaarder dan numbered placeholders.

### 3. Separation of concerns
Door HTML volledig gescheiden te houden van PHP business logic, wordt de code makkelijker te onderhouden. Views bevatten alleen presentatielogica, geen database-queries.

### 4. Post-Redirect-Get pattern
Dit patroon voorkomt dubbele form submissions bij het refreshen van de pagina. Na elke POST-actie volgt een redirect naar een GET-request.

### 5. Error handling
Goede error handling is cruciaal. Try-catch blocks in de database-connectie voorkomen dat gevoelige informatie naar de gebruiker wordt getoond bij fouten.

### 6. Code organisatie
Een logische mappenstructuur maakt het project overzichtelijk:
```
controllers/ → Application logic
models/      → Database interactions
views/       → Presentation
config/      → Configuration
sql/         → Database scripts
```

### 7. Naamgeving conventies
Consequente Engelse naamgeving maakt de code professioneler en universeel toepasbaar:
- Classes: PascalCase (ArticleController)
- Methods: camelCase (readAll, deleteOne)
- Variables: snake_case voor database ($created_at)

## Mogelijke verbeteringen

1. **Validatie**: Meer uitgebreide validatie van formulier-input (lengte, formaat)
2. **Paginering**: Voor grote aantallen artikelen
3. **Zoekfunctie**: Artikelen zoeken op titel of auteur
4. **Sessions**: Voor flash messages die automatisch verdwijnen
5. **Authentication**: Inlog-systeem voor auteurs
6. **Rich text editor**: WYSIWYG editor voor content
7. **Image uploads**: Afbeeldingen toevoegen aan artikelen
8. **RESTful API**: JSON API endpoints voor externe toegang
9. **Unit tests**: Geautomatiseerde tests voor models en controllers
10. **Error logging**: Errors loggen naar bestand in plaats van tonen aan gebruiker

## Conclusie

Deze opdracht heeft mij goed inzicht gegeven in het MVC design pattern en hoe dit de code-organisatie verbetert. Door systematisch te debuggen en per versie problemen op te lossen, heb ik een werkende CRUD-applicatie gebouwd die voldoet aan alle eisen. Het gebruik van PDO, prepared statements en het MVC-patroon zorgen voor een veilige en schaalbare applicatie die als basis kan dienen voor complexere projecten.
