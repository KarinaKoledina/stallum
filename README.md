# STALLUM – Stable Management System

Projektübersicht
STALLUM ist eine Webanwendung zur Verwaltung von Pferden, Aufenthalten und Notizen in einem Stall.
Der Schwerpunkt liegt auf einer klaren MVC-Struktur, einem einheitlichen UI-Standard und einer stabilen, abgeschlossenen Kernfunktionalität.

Funktionen
- Pferdeverwaltung (CRUD): Liste, Anlegen, Bearbeiten, Löschen
- Aufenthalte: Start, Ende, Laufzeit (inkl. Live-Dauer bei aktivem Aufenthalt)
- Notizen: Notizen pro Pferd + zentrale Notizenübersicht mit Filter
- Bericht: Aufenthaltsbericht pro Pferd mit Zeitraumfilter und Druckansicht
- Einheitliches UI: gleiche Button-Formate, gleiche Tabellenlogik und gemeinsame Styles

Technologien
- Laravel (Blade Templates, Routing, Controller, Eloquent)
- PHP
- MySQL
- CSS: zentralisiert über resources/css/app.css (keine Inline-Styles in den Views)

Projektstruktur (Kurz)
- routes: definierte Routen für Horses, Stays, Notes und Report
- controller: Logik in Controllern, Views bleiben schlank
- views: gemeinsames Layout über resources/views/layouts/app.blade.php
- styles: einheitliche Styles über resources/css/app.css

UI-Standardisierung
Im Projekt wurde bewusst ein einheitlicher Seitenaufbau umgesetzt:
- alle Seiten verwenden das gleiche Layout
- Buttons sind überall gleich formatiert
- Tabellen sind auf ein gemeinsames Layout standardisiert
- Navigation (Zurück-Buttons) ist konsistent (ohne Sonderzeichen/Varianten)
- Druckansicht: Elemente mit no-print werden beim Drucken ausgeblendet

Bewusste Entscheidungen (für Nachvollziehbarkeit)
- Explizite Routen: die Routen sind bewusst klar und nachvollziehbar definiert, statt alles zu abstrahieren
- Fokus auf stabilen Kern: das Projekt ist abgeschlossen und nicht mit zusätzlichen Features überladen
- Desktop-optimiertes Tabellenlayout: übersichtliche Darstellung für die Abgabe und Bewertung

Installation (lokal)
1) Repository klonen
2) Abhängigkeiten installieren:
   composer install
   npm install

3) .env anlegen:
   cp .env.example .env
   php artisan key:generate

4) Datenbank konfigurieren:
   DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env setzen

5) Migrationen ausführen:
   php artisan migrate

6) Dev-Server starten:
   php artisan serve
   npm run dev

Aufruf
- http://127.0.0.1:8000/

Status
Das Projekt ist funktional abgeschlossen, stabil und für die Abgabe vorbereitet.
Der Schwerpunkt liegt auf Wartbarkeit, Konsistenz und sauberer Projektstruktur.

Ausblick (optional)
- Notizen könnten in einen eigenen Controller ausgelagert werden (Trennung von Verantwortlichkeiten)
- Tabellenlayout könnte optional responsiv erweitert werden (Mobile-Optimierung)
- Tests (Feature/Unit) könnten ergänzt werden (Qualitätssicherung)
