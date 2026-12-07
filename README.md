# WordPress-Theme für den Musikverein Vilsingen

`mvvtheme2/` enthält das klassische Theme für [mv-vilsingen.de](https://www.mv-vilsingen.de/). Es benötigt kein übergeordnetes Theme. Der Ordnername `mvvtheme2` bleibt bei folgenden Updates gleich, damit WordPress das vorhandene Theme ersetzt und seine Einstellungen weiterhin zuordnet.

## Installation und Updates

1. Im gewünschten [GitHub-Release](https://github.com/mstroppel/mvvtheme/releases) die Datei **`mvvtheme2.zip`** unter „Assets“ herunterladen. Die von GitHub automatisch erzeugte „Source code“-ZIP ist dafür nicht geeignet.
2. In WordPress **Design → Themes → Theme hinzufügen → Theme hochladen** wählen und die ZIP installieren. Bei einem Update die bestehende Version ersetzen.
3. Das Theme bei einer Erstinstallation aktivieren. Vor einem Update auf der Live-Seite dieselbe ZIP in der Testkopie installieren und prüfen.

Auch eine ältere Release-ZIP lässt sich auf diesem Weg wieder installieren. Die ZIP enthält nur Theme-Dateien. Inhalte, Medien, Menüs, Widgets, Plugins und zusätzliches CSS werden separat in WordPress verwaltet.

### Wechsel von `mvvtheme1` auf `mvvtheme2`

WordPress installiert Version 0.2 als separates Theme „Musikverein Vilsingen 2“. `mvvtheme1` bleibt bis zur Aktivierung der neuen Version das aktive Theme. Nach dem Wechsel in der Testkopie prüfen, ob Menüs und Widgets richtig zugeordnet sind und ob zusätzliches CSS oder andere Theme-Einstellungen übernommen werden müssen. Für die Rückkehr kann das bisherige Theme wieder aktiviert werden.

## Entwicklung und Releases

- `mvvtheme2/`: PHP-Templates, CSS und Theme-Grafiken. Die bisherige Änderungshistorie steht in `mvvtheme2/Change.txt`.
- `scripts/package-theme.sh`: erstellt `dist/mvvtheme2.zip` aus dem letzten Commit. Lokal mit `sh scripts/package-theme.sh` ausführen. Für einen anderen Commit oder Tag mit Ordner `mvvtheme2/` können ZIP-Pfad und Git-Referenz als Argumente angegeben werden.
- `.github/workflows/theme.yml`: prüft die PHP-Syntax, installiert die ZIP in einer frischen WordPress-Instanz und ruft dort eine Testseite auf. Die Prüfung verwendet PHP 8.3. Über **Actions → WordPress theme → Run workflow** lässt sich auch eine konkrete WordPress-Version oder `nightly` prüfen.
- Für einen Release `Version` in `mvvtheme2/style.css` setzen und den Stand auf `main` taggen (`v` gefolgt von genau dieser Version, zum Beispiel `v0.2`). Beim Push des Tags veröffentlicht GitHub Actions nach erfolgreichen Prüfungen den Release mit der getesteten ZIP.

## Besonderheiten der bestehenden Website

Die aktuelle Navigation wird über das FlexiPages-Widget in `sidebar1` ausgegeben; ohne Widget zeigt das Theme eine einfache Seitenliste. Die Bilderleiste nutzt `sidebar3`. Das Theme enthält Sonderbehandlungen für die WordPress-Seiten mit den IDs `4` (Start), `1121` (Termine) und `28` (Links). Eine frische WordPress-Installation bildet diese Einstellungen und Inhalte nicht ab.

Vor einem größeren WordPress-Update in einer Testkopie der Vereinsseite Startseite, Menü, Termine, Berichte, Galerie und Kontaktformular prüfen. Auch die PHP-Version des Hostings und die bestehenden Plugins sollten der Live-Seite entsprechen.
