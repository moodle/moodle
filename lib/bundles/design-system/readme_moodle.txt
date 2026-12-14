The content of this directory is automatically managed by the `npm install` and `npm update` commands.

Moodle customisations
---------------------
TEMPORARY - MDL-90905 (applied automatically by scripts/packages/update-design-system.mjs)

js/components/_index.legacy.scss: min( and max( are capitalised to Min( and Max(, for example:

    - line-height: max(var(--mds-line-height-paragraph-xs), 16px);
    + line-height: Max(var(--mds-line-height-paragraph-xs), 16px);

Why: SassC (LibSass) treats a lowercase max()/min() as its own Sass function, which only accepts numbers, so
max(var(--token), 16px) fails to compile and Boost CSS comes back empty when "pathtosassc" is set
(theme_boost\scss_test::test_scss_compilation_with_sassc). scssphp and browsers are unaffected. CSS function names are
case-insensitive, so Max() is evaluated identically by browsers, and scssphp normalises it back to lowercase.
Core already uses the same trick for Min() in theme/boost/scss/moodle/layout.scss.

Upstream fix: https://github.com/moodlehq/design-system/pull/443 (the legacy SCSS build capitalises min( and max( itself).

REVERT: once PR 443 is merged and a design system release containing it is installed, remove
applyLegacyScssWorkaround() from scripts/packages/update-design-system.mjs, remove the <customised/> marker for
bundles/design-system from lib/thirdpartylibs.xml, and rerun "npm run update-packages -- design-system".
