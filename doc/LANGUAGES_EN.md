# Language and Help System

## Language

`Micro\OpenvpnWebadmin\Util\Lang` loads `src/Lang/<locale>/lang.php`. Existing locale directories are detected dynamically by their ISO codes. The application starts the session in `src/load.php`, then reads `$_SESSION['lang']` and passes the value to `Lang::init()`. When the language is changed, the router stores the selected code in the existing session and reinitialises the class. The language class does not handle cookies or sessions.

As soon as a new language directory containing a `lang.php` file is copied into the system, the language becomes available for selection in the web interface. The German, French and English language files included with the system are useful examples to follow.

Additional web interface languages are currently available in:

* Spanish
* Japanese
* Polish
* Brazilian Portuguese
* Russian
* Turkish
* Chinese
* Persian

I am happy to make them available to you, but would appreciate a small contribution. [Donate](https://liberapay.com/Wutze/)

## Help Texts and Document References

The system can do more than display translations. Some people need additional guidance. For this purpose, the language files contain a special marker that can be used with any translation displayed on the website. Some central guides and help texts are currently available, but you can also define your own.

For example, in the `/src/Lang/en_GB` language directory, you can add your own definitions to `lang.self.php`. Updates do not touch this file, so it remains your own customisation of the system. The `_WELCOME` key below shows how help texts can be linked on the website.

```php
'_WELCOME' => 'Welcome [HELP_DOC/other/:TEXT]',
```

Everything between the square brackets is the relevant part that opens your documentation.

* `[HELP_DOC  .... ]` tells the language system to look for a help page. In this example, the help page should load and display `BEISPIEL.md`. The HELP_DOC system therefore looks in:
* `/doc/Lang/<the selected language>/other/BEISPIEL.md` and displays it in a modal. As `other` is a system directory, you should place your own files in another directory within the same language directory. One option is `self`, to make it clear that these are your own customisations. The entry in `lang.self.php` would then look like this:
* `'_WELCOME' => 'Welcome [HELP_DOC/self/:BEISPIEL]'`
* This entry then loads your file from `/doc/Lang/<the selected language>/self/BEISPIEL.md`.
* The system directories are `/other|system/`; all other directories are not system directories and are not touched by updates.

The components may contain only letters, digits, underscores and hyphens. `HELP_` keys contain labels and messages for the help modal. Missing Markdown files are reported as unavailable; no default file from another language is used.

## For Developers

All language files are copied to `/src/Lang`. The directory name is the ISO code of the respective language, and the language file itself is always named `lang.php`. Make sure that individual entries **ALWAYS** appear on the same line number! If you cannot find a translation for a variable in the language template, use English as the reference.

## Customised Language Files

Any changes you make to the original language files are automatically overwritten during updates. If you wish to make changes, use a separate file named `lang.self.php` and place it in the same language directory as the original.

If present, `lang.php` automatically loads your `lang.self.php` and replaces the keys you have chosen with your own values. ***Important***: The keys must be the same; only their contents are replaced. Your own file is not modified or deleted by the system or during updates.
