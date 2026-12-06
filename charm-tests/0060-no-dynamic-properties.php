<?php
/**
 * No dynamic properties (deprecated since PHP 8.2, an error in PHP 9): Snippet::$namespace and
 * StringTools::$length were created undeclared, and under `php -n` the deprecation was printed into
 * the output of the tutorials' standalone parsers (0050, 0054 failed on PHP 8.3 in a clean container).
 */
use Charm\Parsing\GrammarParser;
use Charm\Parsing\Util\StringTools;

return [
    "Parsing a grammar with a snippet, and StringTools, create no dynamic properties",
    function (string $what) {
        $deprecations = [];
        set_error_handler(function (int $no, string $msg) use (&$deprecations) {
            if (str_contains($msg, 'dynamic property')) {
                $deprecations[] = $msg;
            }
            return true;
        }, E_DEPRECATED);
        try {
            'snippet' === $what
                ? (new GrammarParser())->parse('R = "a" <? return 1; ?>', 'test')
                : new StringTools('abc');
        } finally {
            restore_error_handler();
        }
        return $deprecations;
    },
    [ 'snippet', [] ],
    [ 'StringTools', [] ],
];
