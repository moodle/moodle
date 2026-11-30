Description of XMLRPC for PHP library import into Moodle.

Source: https://github.com/gggeek/phpxmlrpc

This library provides XMLRPC client and server support
from PHP code. It's a modern replacement for the old
(removed from core since PHP 8.0) xmlrpc extension.

To update:
- Pick a release of the library @ https://github.com/gggeek/phpxmlrpc/releases.
- Download or checkout it.
- Delete the contents of the lib/phpxmlrpc/src directory completely.
- Copy the /src directory of the library to lib/phpxmlrpc/.
- Remove the following files:
  - lib/phpxmlrpc/src/Autoloader.php
- Copy the following files to lib/phpxmlrpc:
  - composer.json
  - license.txt
  - README.md
  - NEWS.md
- Edit lib/thirdpartylibs.xml and update the information details too.

Moodle changes
--------------
- MDL-90781: the non-canonical casts (double) and (integer), deprecated in PHP 8.5, have been replaced by (float) and
  (int) in src/Helper/XMLParser.php, src/Server.php and src/Value.php. Upstream no longer has these casts
  in 4.11.6; the library has NOT been upgraded in this branch.
- MDL-90781: xml_parser_free() (src/Helper/XMLParser.php) and curl_close() (src/Client.php) are deprecated in PHP 8.5
  (no-ops since PHP 8.0). The calls are now guarded with `if (PHP_VERSION_ID < 80000)`, same as 4.11.6 does upstream.
- MDL-90781: the library is no longer required via composer.json (it was phpxmlrpc/phpxmlrpc 4.11.1), because it now
  carries Moodle specific changes. Re-add it to composer.json if these changes are ever dropped.
