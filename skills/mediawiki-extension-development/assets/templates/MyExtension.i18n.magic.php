<?php
/**
 * Internationalisation file for magic words.
 *
 * This file provides localized magic word definitions for parser functions
 * and magic variables. The first parameter (0 or 1) indicates if the magic
 * word is case-sensitive (0 = case-insensitive, 1 = case-sensitive).
 *
 * @file
 */

$magicWords = [];

/** English (English) */
$magicWords['en'] = [
	// Parser function: {{#myfunction:arg1|arg2}}
	'myfunction' => [ 0, 'myfunction' ],

	// Parser function with case-sensitive name
	'myotherfunction' => [ 1, 'myotherfunction' ],

	// Magic variable: {{MYWORD}}
	'myword' => [ 0, 'MYWORD' ],

	// Magic variable with parameters
	'mydata' => [ 0, 'MYDATA' ],
];

/** Dutch (Nederlands) */
$magicWords['nl'] = [
	'myfunction' => [ 0, 'mijnfunctie' ],
	'myotherfunction' => [ 1, 'mijnanderefunctie' ],
	'myword' => [ 0, 'MIJNWOORD' ],
	'mydata' => [ 0, 'MIJNDATA' ],
];

/** German (Deutsch) */
$magicWords['de'] = [
	'myfunction' => [ 0, 'meinefunktion' ],
	'myotherfunction' => [ 1, 'meineanderefunktion' ],
	'myword' => [ 0, 'MEINWORT' ],
	'mydata' => [ 0, 'MEINDATEN' ],
];
