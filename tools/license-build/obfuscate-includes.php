<?php
/** Conservative whole-file string obfuscation, with no runtime decoder. */
declare(strict_types=1);
require_once __DIR__ . '/obfuscate.php';

function decodeSingleLiteral(string $literal): string {
    $inner = substr($literal, 1, -1); $value = '';
    for ($i = 0; $i < strlen($inner); $i++) {
        if ($inner[$i] === '\\' && $i + 1 < strlen($inner) && in_array($inner[$i + 1], ['\\', "'"], true)) $i++;
        $value .= $inner[$i];
    }
    return $value;
}
function hexLiteral(string $value): string {
    return '"' . implode('', array_map(static fn($byte) => sprintf('\\x%02x', ord($byte)), str_split($value))) . '"';
}
function transformIncludes(string $source): string {
    $out = '';
    foreach (token_get_all($source, TOKEN_PARSE) as $token) {
        if (!is_array($token)) { $out .= $token; continue; }
        [$kind, $text] = $token;
        if ($kind === T_HALT_COMPILER) throw new RuntimeException('__halt_compiler unsupported');
        // Preserve docblocks for reflection/annotation users, and preserve newline
        // counts everywhere so __LINE__ and diagnostic line numbers remain stable.
        if ($kind === T_COMMENT) $text = str_repeat("\n", substr_count($text, "\n")) . ' ';
        elseif ($kind === T_WHITESPACE) $text = str_contains($text, "\n") ? str_repeat("\n", substr_count($text, "\n")) : ' ';
        elseif ($kind === T_CONSTANT_ENCAPSED_STRING && str_starts_with($text, "'") && !str_contains($text, "\n")) $text = hexLiteral(decodeSingleLiteral($text));
        $out .= $text;
    }
    token_get_all($out, TOKEN_PARSE);
    // Canonical token comparison: apart from trivia and equivalent single-string
    // representations, every token and identifier must be unchanged.
    if (canonicalIncludes($source) !== canonicalIncludes($out)) throw new RuntimeException('Token invariant violated');
    return $out;
}
function canonicalIncludes(string $source): array {
    $out = [];
    foreach (token_get_all($source, TOKEN_PARSE) as $token) {
        if (!is_array($token)) { $out[] = $token; continue; }
        [$kind, $text] = $token;
        if (in_array($kind, [T_COMMENT, T_WHITESPACE], true)) continue;
        if ($kind === T_CONSTANT_ENCAPSED_STRING) {
            if (str_starts_with($text, "'")) $text = 'value:' . bin2hex(decodeSingleLiteral($text));
            elseif (preg_match('/^"(?:\\\\x[0-9a-f]{2})*"$/D', $text)) {
                $text = 'value:' . str_replace('\\x', '', substr($text, 1, -1));
            }
        }
        $out[] = [$kind, $text];
    }
    return $out;
}
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    if ($argc !== 4 || realpath($argv[1]) === realpath($argv[2])) throw new RuntimeException('Usage: php obfuscate-includes.php input output relative-path');
    $source = file_get_contents($argv[1]);
    if ($argv[3] === 'includes/features/class-tigerroi-license.php') $source = transformLicense($source);
    $out = transformIncludes($source);
    if (file_put_contents($argv[2], $out) === false) throw new RuntimeException('Write failed');
}
