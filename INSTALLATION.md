# Installationsanleitung

## Schnellstart

### Option 1: Mit DDEV (Empfohlen)

```bash
# 1. DDEV initialisieren
ddev config --project-type=craftcms --docroot=web

# 2. DDEV starten
ddev start

# 3. Composer Dependencies installieren
ddev composer install

# 4. Craft CMS installieren
ddev exec php craft install

# 5. Website öffnen
ddev launch
```

### Option 2: Manuelle Installation

#### 1. Composer Dependencies installieren

```bash
composer install
```

#### 2. Umgebungsvariablen konfigurieren

Erstellen Sie eine `.env` Datei im Projektroot mit folgendem Inhalt:

```env
# The environment Craft is currently running in
ENVIRONMENT="dev"

# The secure key Craft will use (wird bei Installation generiert)
SECURITY_KEY=""

# Database configuration
DB_DRIVER="mysql"
DB_SERVER="localhost"
DB_USER="root"
DB_PASSWORD=""
DB_DATABASE="craft_atelier"
DB_TABLE_PREFIX=""
DB_PORT="3306"

# Site URLs
PRIMARY_SITE_URL="http://localhost:8080"
CP_BASE_URL="http://localhost:8080/admin"
```

#### 3. Datenbank erstellen

Erstellen Sie eine MySQL-Datenbank für das Projekt:

```sql
CREATE DATABASE craft_atelier CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### 4. Craft CMS installieren

Rufen Sie die Website im Browser auf (z.B. `http://localhost:8080`) und folgen Sie dem Installationsassistenten.

Oder führen Sie die Installation über die Kommandozeile aus:

```bash
php craft install
```

Sie werden nach folgenden Informationen gefragt:
- Admin-Benutzername
- E-Mail-Adresse
- Passwort
- Datenbank-Verbindungsdaten (falls nicht in .env)

#### 5. Web-Server konfigurieren

**Apache**: Die `.htaccess` Datei ist bereits vorhanden.

**Nginx**: Siehe Beispiel-Konfiguration im README.md

**PHP Built-in Server** (für Entwicklung):

```bash
cd web
php -S localhost:8080
```

## Nach der Installation

1. Lesen Sie `CRAFT_SETUP.md` für die Konfiguration von Sektionen, Feldern und Einträgen
2. Passen Sie die Templates in `templates/` an
3. Bearbeiten Sie das CSS in `web/assets/css/main.css`

## Troubleshooting

### Composer Fehler

Stellen Sie sicher, dass Composer installiert ist:
```bash
composer --version
```

### Datenbank-Verbindungsfehler

- Überprüfen Sie die Datenbank-Zugangsdaten in `.env`
- Stellen Sie sicher, dass die Datenbank existiert
- Überprüfen Sie, ob MySQL/PostgreSQL läuft

### Berechtigungsfehler

Stellen Sie sicher, dass das `storage/` Verzeichnis beschreibbar ist:

```bash
chmod -R 775 storage/
```

### CSS wird nicht geladen

- Überprüfen Sie, ob die Datei `web/assets/css/main.css` existiert
- Überprüfen Sie die URL im Browser (sollte `/assets/css/main.css` sein)
- Leeren Sie den Browser-Cache

## Nächste Schritte

Nach erfolgreicher Installation:

1. ✅ Craft CMS ist installiert
2. ⏭️ Sektionen erstellen (siehe `CRAFT_SETUP.md`)
3. ⏭️ Felder definieren (siehe `CRAFT_SETUP.md`)
4. ⏭️ Einträge erstellen
5. ⏭️ Templates anpassen
6. ⏭️ Styling verfeinern

