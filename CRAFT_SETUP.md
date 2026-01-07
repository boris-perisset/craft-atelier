# Craft CMS Setup-Anleitung

Nach der Installation von Craft CMS müssen Sie folgende Schritte durchführen, um die Website vollständig einzurichten:

## 1. Sektionen erstellen

Im Craft CMS Control Panel (unter `/admin`) gehen Sie zu **Settings → Sections** und erstellen Sie folgende Sektionen:

### Homepage (Single)
- **Handle**: `homepage`
- **Type**: Single
- **Template**: `index`
- **URI Format**: `__home__`

### Services (Channel)
- **Handle**: `services`
- **Type**: Channel
- **Template**: `services/_entry`
- **URI Format**: `services/{slug}`

### Projekte (Channel)
- **Handle**: `projekte`
- **Type**: Channel
- **Template**: `projekte/_entry`
- **URI Format**: `projekte/{slug}`

### Kontakt (Single)
- **Handle**: `kontakt`
- **Type**: Single
- **Template**: `kontakt`
- **URI Format**: `kontakt`

## 2. Felder erstellen

Gehen Sie zu **Settings → Fields** und erstellen Sie folgende Feldergruppen:

### Services Fields
- **Title** (Standard)
- **Description** (Plain Text oder Redactor)
- **Features** (Matrix oder Plain Text)
- **Image** (Assets)

### Projekte Fields
- **Title** (Standard)
- **Description** (Plain Text oder Redactor)
- **Client** (Plain Text)
- **Year** (Number)
- **Images** (Assets)
- **Link** (URL)

### Homepage Fields
- **Hero Title** (Plain Text)
- **Hero Subtitle** (Plain Text)
- **Hero Description** (Plain Text)
- **Clients Section Title** (Plain Text)
- **Clients Logos** (Assets)
- **Offer Section Title** (Plain Text)
- **Intrinsic Design Content** (Redactor)
- **Services Overview** (Matrix oder Entries)
- **Contact CTA Title** (Plain Text)

## 3. Einträge erstellen

Nachdem Sie die Sektionen und Felder erstellt haben:

1. Gehen Sie zu **Entries**
2. Erstellen Sie Einträge für die Homepage, Services, Projekte und Kontakt-Seite
3. Füllen Sie die Inhalte entsprechend Ihrer ursprünglichen Website aus

## 4. Assets konfigurieren

Gehen Sie zu **Settings → Assets → Volumes** und erstellen Sie ein Volume für:

- **Name**: Site Assets
- **Handle**: `siteAssets`
- **File System Path**: `@webroot/assets/images`
- **Base URL**: `/assets/images`

## 5. Templates anpassen

Die Basis-Templates sind bereits erstellt. Sie können diese in `templates/` anpassen:

- `index.twig` - Homepage
- `services.twig` - Services-Übersicht
- `projekte.twig` - Projekte-Übersicht
- `kontakt.twig` - Kontakt-Seite
- `_layouts/main.twig` - Haupt-Layout

## 6. Styling anpassen

Das Basis-CSS befindet sich in `web/assets/css/main.css`. Passen Sie es an Ihr Design an.

## 7. Weitere Anpassungen

- **Plugins**: Installieren Sie benötigte Plugins über den Plugin Store
- **SEO**: Konfigurieren Sie SEO-Felder mit einem SEO-Plugin (z.B. SEOmatic)
- **Formulare**: Für Kontaktformulare können Sie das Plugin "Formie" verwenden

## Tipps

- Verwenden Sie Craft's Matrix-Feld für flexible Inhaltsblöcke
- Nutzen Sie Entries-Relations für verknüpfte Inhalte
- Testen Sie die Website auf verschiedenen Geräten (responsive Design)

