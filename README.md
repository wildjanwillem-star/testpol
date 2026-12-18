# Van de Pol Kipspecialiteiten – website met beheer

Nieuwe website voor vandepolkip.nl met een eigen beheeromgeving op **/admin**.
Gemaakt in gewoon PHP zonder database, zodat het op vrijwel elk webhostingpakket draait
(ook het pakket waar de huidige WordPress-site nu op staat).

## Wat kan er in /admin worden aangepast?
- **Prijzen**: producten toevoegen, verwijderen, volgorde wijzigen, prijs en eenheid (per kg, per ons, per stuk…)
- **Teksten**: bedrijfsnaam, slogan, "Over ons"
- **Winkel & openingstijden**
- **Productlijst** (groothandel/levering)
- **Actie**: aan/uit zetten, titel, tekst en afbeelding
- **Contact**: adres, telefoon, e-mail, Facebook, klantenlogin-link, Google Maps
- **Logo & afbeeldingen**: logo en grote foto bovenaan uploaden
- **Wachtwoord** wijzigen

Wijzigingen staan direct op de website.

## Installeren
1. Vereisten: PHP 8.0 of hoger (Apache aanbevolen, `.htaccess` beschermt de mappen `data/` en `inc/`).
2. Upload alle bestanden naar de hoofdmap van de website.
3. Zorg dat de webserver mag schrijven in `data/` en `uploads/`.
4. Ga **direct** naar `https://vandepolkip.nl/admin`. De eerste keer vraagt de site om een
   gebruikersnaam en wachtwoord aan te maken (minimaal 10 tekens). Daarna is dat de login.
5. Upload onder *Logo & afbeeldingen* het echte logo en een foto voor bovenaan.

Wachtwoord vergeten? Verwijder `data/admin.json` via FTP en open /admin opnieuw om een nieuw account te maken.

## Lokaal testen
```
php -S localhost:8080
```
en open http://localhost:8080 en http://localhost:8080/admin

## Bestanden
- `index.php` – homepage
- `over-ons/`, `producten/`, `de-winkel/` (openingstijden + prijslijst), `actie/`, `contact/` – losse pagina's
- `inc/layout.php` – gedeelde kop, menu en voettekst
- `admin/index.php` – beheeromgeving
- `data/content.json` – alle teksten en prijzen
- `uploads/` – geüploade afbeeldingen
