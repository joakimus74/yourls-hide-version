# Hide Version for YOURLS

[![Listed in Awesome YOURLS!](https://img.shields.io/badge/Awesome-YOURLS-C5A3BE)](https://github.com/YOURLS/awesome-yourls/)

🇸🇪 [Svensk version längre ner](#svenska)

Visitors who are not signed in no longer see the YOURLS version. The footer text, the generator meta tag, and the `?v=` query on stylesheets and scripts lose the version number. A signed-in user still sees the version in the footer, and the page source is left unchanged for that user.

License: MIT.

## Install

Clone this repository into `user/plugins/yourls-hide-version` and activate **Hide Version**. There is no settings page and no `config.php` constant.

The replacement query value is a short hash of the version and `YOURLS_SITE`. Browsers still refresh cached files when YOURLS is upgraded, and the public HTML does not name the version.

Do not cache the HTML. A cache such as Varnish will keep serving the old version string until that cache is purged. Do not cache `yourls-loader.php`.

Requires YOURLS 1.10.5 or newer and PHP 8.1 or newer. To upgrade, replace this folder. This plugin stores nothing.

## Upgrade and uninstall

Replace this directory, or pull the latest commit, to upgrade. When this plugin needs a library, `vendor/` is already included. Settings stay in the YOURLS database. Deactivating or deleting the plugin does not delete those settings. If password sign-in was turned off, put `define('YOURLS_PASSKEY_PASSWORD_LOGIN', true);` in `user/config.php` before removing [Passkeys](https://github.com/joakimus74/yourls-passkeys), or deactivate that plugin and the password form returns.

## Security

This plugin stores nothing and adds no secret. It rewrites the HTML sent to visitors who are not signed in. Signed-in responses are unchanged. A cache in front of the site can keep an old version string until that cache is purged.

Report a vulnerability privately to the maintainer of the install. Do not open a public issue that includes a working exploit, a live token, or a recovery code. See [SECURITY.md](SECURITY.md).

## Accessibility

Pages this plugin renders aim at WCAG 2.2 AAA for contrast, target size, and keyboard use, and at least AA elsewhere. Text, buttons, and links it colours are at least 7:1. Focus is a 3px outline. Action controls are at least 44px on the short side. Errors are exposed as alerts. This is not a certificate for unmodified YOURLS admin screens.

## Other plugins

- [AI Connector](https://github.com/joakimus74/yourls-ai-connector)
- [QR Styles](https://github.com/joakimus74/yourls-qr-styles)
- [Affiliate Switch](https://github.com/joakimus74/yourls-affiliate-switch)
- [Front Page & Themes](https://github.com/joakimus74/yourls-front-themes)
- [Passkeys](https://github.com/joakimus74/yourls-passkeys)
- [External sign-in](https://github.com/joakimus74/yourls-oidc-login)
- [Link check](https://github.com/joakimus74/yourls-link-checker)

## How AI was used

This plugin was built with heavy AI assistance, using Cursor cloud agents in December 2026. The exact model version for each change was not recorded. I (Joakim Uppsäll-Sjögren) decided what it should do, wrote the requirements, including the accessibility goals, and tested it on my own live YOURLS install. Most of the code, tests and documentation were written by the AI agents, which is why the commits are by `Cursor Agent`. Every change was checked against the automated tests before it was published.

If you find a bug or a security issue, please open an issue.

---

<a id="svenska"></a>

## Svenska

Besökare som inte är inloggade ser inte YOURLS versionsnummer. Sidfoten, generator-taggen och `?v=` på stilmallar och skript tappar versionsnumret. En inloggad användare ser fortfarande versionen i sidfoten, och källkoden lämnas oförändrad för den användaren.

Licens: MIT.

### Installation

Klona det här arkivet till `user/plugins/yourls-hide-version` och aktivera **Hide Version**. Det finns ingen inställningssida och ingen konstant i `config.php`.

Ersättningsvärdet är en kort hash av versionen och `YOURLS_SITE`. Webbläsare hämtar ändå nya filer vid en uppgradering, och den publika HTML-koden nämner inte versionen.

Cacha inte HTML-svaret. En cache som Varnish visar det gamla versionsnumret tills cachen rensas. Cacha inte `yourls-loader.php`.

Kräver YOURLS 1.10.5 eller nyare och PHP 8.1 eller nyare. För att uppgradera, ersätt den här mappen. Det här tillägget lagrar ingenting.

### Uppgradering och avinstallation

Ersätt den här katalogen, eller hämta den senaste committen, för att uppgradera. När det här tillägget behöver ett bibliotek ingår `vendor/` redan. Inställningarna stannar i YOURLS-databasen. Att inaktivera eller ta bort tillägget raderar inte de inställningarna. Om inloggning med lösenord har stängts av, lägg `define('YOURLS_PASSKEY_PASSWORD_LOGIN', true);` i `user/config.php` innan du tar bort [Passkeys](https://github.com/joakimus74/yourls-passkeys). Eller inaktivera det tillägget, så kommer lösenordsformuläret tillbaka.

### Säkerhet

Det här tillägget lagrar ingenting och lägger inte till någon hemlighet. Det skriver om HTML som skickas till besökare som inte är inloggade. Svar till inloggade användare ändras inte. En cache framför webbplatsen kan behålla en gammal versionssträng tills den cachen rensas.

Rapportera en sårbarhet privat till den som sköter installationen. Öppna inte en publik issue som innehåller ett fungerande exploit, en aktiv token eller en återställningskod. Se [SECURITY.md](SECURITY.md).

### Tillgänglighet

Sidor som det här tillägget renderar har som mål WCAG 2.2 AAA för kontrast, målstorlek och tangentbordsanvändning, och minst AA i övrigt. Text, knappar och länkar som det färgar har minst 7:1. Fokus är en kontur på 3px. Kontroller för åtgärder är minst 44px på den korta sidan. Fel visas som alerts. Det här är inte ett certifikat för oförändrade adminsidor i YOURLS.

### Andra tillägg

- [AI Connector](https://github.com/joakimus74/yourls-ai-connector)
- [QR Styles](https://github.com/joakimus74/yourls-qr-styles)
- [Affiliate Switch](https://github.com/joakimus74/yourls-affiliate-switch)
- [Front Page & Themes](https://github.com/joakimus74/yourls-front-themes)
- [Passkeys](https://github.com/joakimus74/yourls-passkeys)
- [External sign-in](https://github.com/joakimus74/yourls-oidc-login)
- [Link check](https://github.com/joakimus74/yourls-link-checker)

### Så användes AI

Det här tillägget byggdes med mycket hjälp av AI, med Cursors molnagenter i december 2026. Exakt vilken modellversion som användes för varje ändring sparades inte. Jag (Joakim Uppsäll-Sjögren) bestämde vad det skulle göra, skrev kraven, bland annat målen för tillgänglighet, och testade det på min egen YOURLS-installation som är i drift. Det mesta av koden, testerna och dokumentationen skrevs av AI-agenterna. Därför står commitarna på `Cursor Agent`. Varje ändring kontrollerades mot de automatiska testerna innan den publicerades.

Om du hittar ett fel eller ett säkerhetsproblem, öppna gärna en issue.
