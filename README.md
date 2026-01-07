# Atelier Périsset - Craft CMS Website

Dieses Projekt ist ein Nachbau der Website [atelier-perisset.ch](http://atelier-perisset.ch/) mit Craft CMS.

## Voraussetzungen

- PHP >= 8.0.2
- Composer
- MySQL oder PostgreSQL
- Web-Server (Apache/Nginx) oder lokale Entwicklungsumgebung (DDEV, MAMP, etc.)

## Installation

### 1. Dependencies installieren

```bash
composer install
```

### 2. Umgebungsvariablen konfigurieren

Kopieren Sie die `.env.example` Datei zu `.env` und passen Sie die Werte an:

```bash
cp .env.example .env
```

Bearbeiten Sie die `.env` Datei und setzen Sie:
- `SECURITY_KEY`: Generieren Sie einen zufälligen Schlüssel (wird bei der Installation automatisch generiert)
- `DB_DRIVER`: `mysql` oder `pgsql`
- `DB_SERVER`: Datenbank-Server (meist `localhost`)
- `DB_USER`: Datenbank-Benutzername
- `DB_PASSWORD`: Datenbank-Passwort
- `DB_DATABASE`: Datenbank-Name
- `PRIMARY_SITE_URL`: URL Ihrer Website (z.B. `http://localhost:8080`)

### 3. Craft CMS installieren

Rufen Sie Ihre Website im Browser auf und folgen Sie dem Installationsassistenten, oder führen Sie aus:

```bash
php craft install
```

### 4. Web-Server konfigurieren

Stellen Sie sicher, dass Ihr Web-Server auf das `web/` Verzeichnis zeigt.

#### Apache (.htaccess ist bereits vorhanden)

Das `web/.htaccess` File ist bereits konfiguriert.

#### Nginx

```nginx
server {
    listen 80;
    server_name localhost;
    root /path/to/craft-atelier/web;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

### 5. Mit DDEV (empfohlen für lokale Entwicklung)

```bash
# DDEV initialisieren
ddev config --project-type=craftcms --docroot=web

# DDEV starten
ddev start

# Composer installieren
ddev composer install

# Craft installieren
ddev exec php craft install

# Website öffnen
ddev launch
```

## Projektstruktur

```
craft-atelier/
├── config/          # Craft CMS Konfigurationsdateien
├── templates/       # Twig Templates
│   ├── _layouts/    # Layout Templates
│   ├── index.twig   # Homepage
│   ├── services.twig
│   ├── projekte.twig
│   └── kontakt.twig
├── web/             # Web-Root (öffentlich zugänglich)
│   ├── assets/      # Statische Assets (CSS, JS, Bilder)
│   └── index.php    # Entry Point
├── storage/         # Craft CMS Storage (wird automatisch erstellt)
├── vendor/          # Composer Dependencies
├── .env             # Umgebungsvariablen (nicht in Git)
└── composer.json    # Composer Konfiguration
```

## Nächste Schritte

1. **Sektionen erstellen**: Im Craft CMS Control Panel können Sie Sektionen für Services, Projekte, etc. erstellen
2. **Felder definieren**: Erstellen Sie benutzerdefinierte Felder für Ihre Inhalte
3. **Templates erweitern**: Passen Sie die Templates in `templates/` an Ihre Bedürfnisse an
4. **Styling verfeinern**: Bearbeiten Sie `web/assets/css/main.css` für das finale Design

## Support

Bei Fragen kontaktieren Sie: hallo@atelier-perisset.ch

