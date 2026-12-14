// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Script to update the @moodlehq/design-system bundle.
 *
 * @copyright  Andrew Nicols <andrew@nicols.co.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import fs from 'fs';
import chalk from 'chalk';
import path from 'path';
import { fileURLToPath } from 'url';
import { copyFromNodeModules, getPackageVersion, getRootDir } from '../lib/util.mjs';

/**
 * TEMPORARY (MDL-90905): make the legacy SCSS bundle compile with SassC (LibSass).
 *
 * LibSass treats a lowercase min()/max() as its own Sass function, which only accepts numbers, so
 * `max(var(--token), 16px)` fails to compile and Boost CSS comes back empty when "pathtosassc" is set.
 * Capitalising the function name (Max()/Min()) bypasses it: CSS function names are case-insensitive, so browsers
 * evaluate it identically and scssphp normalises it back to lowercase. Core does the same for Min() in
 * theme/boost/scss/moodle/layout.scss.
 *
 * Upstream fix: https://github.com/moodlehq/design-system/pull/443
 * REVERT: remove this function, its postCopy call and the <customised/> marker for bundles/design-system in
 * lib/thirdpartylibs.xml once a design system release containing that fix is installed.
 *
 * @param {string} bundleRoot Absolute path to lib/bundles/design-system.
 */
function applyLegacyScssWorkaround(bundleRoot) {
    const file = path.join(bundleRoot, 'js', 'components', '_index.legacy.scss');
    const css = fs.readFileSync(file, 'utf8');
    // Comments, quoted strings and url() payloads are matched first and left untouched, so only real
    // min( / max( function tokens are rewritten. The lookbehind skips longer names such as `--my-max(`.
    const protectedOrMathFunction = new RegExp([
        String.raw`\/\*[\s\S]*?\*\/`,
        String.raw`"(?:\\[\s\S]|[^"\\])*"`,
        String.raw`'(?:\\[\s\S]|[^'\\])*'`,
        String.raw`[uU][rR][lL]\(\s*(?:"(?:\\[\s\S]|[^"\\])*"|'(?:\\[\s\S]|[^'\\])*'|[^)]*)\s*\)`,
        String.raw`(?<![\w-])(min|max)\(`,
    ].join('|'), 'g');
    const patched = css.replace(
        protectedOrMathFunction,
        (match, name) => (name === undefined ? match : `${name[0].toUpperCase()}${name.slice(1)}(`),
    );

    if (patched !== css) {
        fs.writeFileSync(file, patched);
    }

    fs.appendFileSync(path.join(bundleRoot, 'readme_moodle.txt'), `

Moodle customisations
---------------------
TEMPORARY - MDL-90905 (applied automatically by scripts/packages/update-design-system.mjs)

js/components/_index.legacy.scss: min( and max( are capitalised to Min( and Max(, for example:

    - line-height: max(var(--mds-line-height-paragraph-xs), 16px);
    + line-height: Max(var(--mds-line-height-paragraph-xs), 16px);

Why: SassC (LibSass) treats a lowercase max()/min() as its own Sass function, which only accepts numbers, so
max(var(--token), 16px) fails to compile and Boost CSS comes back empty when "pathtosassc" is set
(theme_boost\\scss_test::test_scss_compilation_with_sassc). scssphp and browsers are unaffected. CSS function names are
case-insensitive, so Max() is evaluated identically by browsers, and scssphp normalises it back to lowercase.
Core already uses the same trick for Min() in theme/boost/scss/moodle/layout.scss.

Upstream fix: https://github.com/moodlehq/design-system/pull/443 (the legacy SCSS build capitalises min( and max( itself).

REVERT: once PR 443 is merged and a design system release containing it is installed, remove
applyLegacyScssWorkaround() from scripts/packages/update-design-system.mjs, remove the <customised/> marker for
bundles/design-system from lib/thirdpartylibs.xml, and rerun "npm run update-packages -- design-system".
`);
    console.log(chalk.green('→ legacy SCSS min()/max() workaround (MDL-90905) ✓'));
}

export async function init() {
    const rootDir = getRootDir();
    const version = getPackageVersion('@moodlehq/design-system');
    const bundleRoot = path.join(rootDir, 'lib', 'bundles', 'design-system');
    const bundleJsRoot = path.join(bundleRoot, 'js');
    const bundleScssRoot = path.join(bundleRoot, 'scss');

    await copyFromNodeModules({
        packageName: '@moodlehq/design-system',
        version,
        cleanDirs: [bundleRoot],
        copies: [
            {
                src: path.join('dist', 'components'),
                dest: path.join(bundleJsRoot, 'components'),
                label: '@moodlehq/design-system JS component bundles',
            },
            { src: path.join('dist', 'index.js'), dest: path.join(bundleJsRoot, 'index.js'), label: '@moodlehq/design-system JS index' },
            { src: path.join('dist', 'index.css'), dest: path.join(bundleJsRoot, 'index.css'), label: '@moodlehq/design-system CSS index' },
            { src: path.join('dist', 'index.d.ts'), dest: path.join(bundleJsRoot, 'index.d.ts'), label: '@moodlehq/design-system TypeScript definitions' },
            {
                src: path.join('dist', 'tokens', 'scss'),
                dest: path.join(bundleScssRoot, 'tokens'),
                label: '@moodlehq/design-system SCSS tokens',
            },
        ],
        readmePaths: [bundleRoot],
        thirdpartylibs: [
            { componentPath: path.join(rootDir, 'lib'), packageLocation: 'bundles/design-system' },
        ],
        postCopy: () => applyLegacyScssWorkaround(bundleRoot),
    });
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
    init().catch((err) => {
        console.error(err.message);
        process.exit(1);
    });
}
