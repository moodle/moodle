PHP CSS Parser
--------------

Import procedure:
```
tempdir=`mktemp -d`
cd $tempdir
composer require sabberworm/php-css-parser
cd -
cp lib/php-css-parser/readme_moodle* $tempdir
rm -rf lib/php-css-parser
cp -rf $tempdir/vendor/sabberworm/php-css-parser lib/php-css-parser
cp -rf $tempdir/readme* lib/php-css-parser
```

Apply the following patches:
- https://github.com/sabberworm/PHP-CSS-Parser/pull/173
- MDL-90781: ParserState::parseCharacter() no longer passes an empty or multi-byte string to ord(), as this is deprecated in
  PHP 8.5. The first byte of the peeked character is used instead (and 0 when there is nothing left to read), keeping
  the previous behaviour. Not fixed upstream in any 8.x release (checked up to 8.9.0).
