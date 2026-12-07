# Hide Version for YOURLS

Visitors who are not signed in no longer see the YOURLS version. The footer text, the generator meta tag, and the `?v=` query on stylesheets and scripts lose the version number. A signed-in user still sees the version in the footer, and the page source is left unchanged for that user.

License: MIT.

## Install

Copy `plugin/hide-version` to `user/plugins/hide-version` and activate **Hide Version**. There is no settings page and no `config.php` constant.

The replacement query value is a short hash of the version and `YOURLS_SITE`. Browsers still refresh cached files when YOURLS is upgraded, and the public HTML does not name the version.

## Svenska

Besökare som inte är inloggade ser inte YOURLS versionsnummer. Sidfoten, generator-taggen och `?v=` på stilmallar och skript tappar versionsnumret. En inloggad användare ser fortfarande versionen i sidfoten, och källkoden lämnas oförändrad för den användaren.

Kopiera `plugin/hide-version` till `user/plugins/hide-version` och aktivera **Hide Version**. Det finns ingen inställningssida och ingen konstant i `config.php`.

Ersättningsvärdet är en kort hash av versionen och `YOURLS_SITE`. Webbläsare hämtar ändå nya filer vid en uppgradering, och den publika HTML-koden nämner inte versionen.
