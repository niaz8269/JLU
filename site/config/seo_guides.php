<?php

/*
| Keyword landing pages ("guides"). One file in resources/guides/{slug}.php = one page at /{slug},
| rendered by resources/views/pages/guide.blade.php. Files starting with "_" are shared data, not pages.
|
| RULE: every fact must come from FACTS.md. Never state 2027 fees, seats or an MOE list for 2027-2028 that FACTS.md does not contain.
| Each guide must stay above 500 words (tests/Feature/SeoGuidesTest.php); only facts in FACTS.md are available, so no guide is padded to a longer target.
*/

$guides = [];
foreach (glob(__DIR__ . '/../resources/guides/[!_]*.php') ?: [] as $file) {
    $guides[basename($file, '.php')] = require $file;
}

// Quick answer + key facts for the top of each guide (resources/guides/_answers.php).
$answers = require __DIR__ . '/../resources/guides/_answers.php';
foreach ($guides as $slug => $g) {
    $guides[$slug] += $answers[$slug] ?? [];
}

return $guides;
