<?php
// Conservative transformation: method signatures and all non-target bytes stay intact.
declare(strict_types=1);
const TARGETS = ['perform_activation', 'validate_license', 'perform_validate_license', 'perform_deactivation'];
function transformLicense(string $source): string {
    $tokens = token_get_all($source, TOKEN_PARSE);
    $out = ''; $seen = []; $depth = 0; $classDepth = null; $pendingClass = false;
    for ($i = 0, $n = count($tokens); $i < $n; $i++) {
        $t = $tokens[$i]; $s = is_array($t) ? $t[1] : $t;
        if (is_array($t) && $t[0] === T_CLASS) {
            $j = $i + 1;
            while (is_array($tokens[$j]) && $tokens[$j][0] === T_WHITESPACE) $j++;
            $pendingClass = is_array($tokens[$j]) && $tokens[$j][1] === 'TigerROI_License';
        }
        if (is_array($t) && $t[0] === T_FUNCTION && $classDepth === $depth) {
            $j = $i + 1;
            while (is_array($tokens[$j]) && $tokens[$j][0] === T_WHITESPACE) $j++;
            $name = is_array($tokens[$j]) ? $tokens[$j][1] : '';
            if (in_array($name, TARGETS, true)) {
                if (isset($seen[$name])) throw new RuntimeException('Duplicate target: ' . $name);
                $seen[$name] = true; $params = [];
                for ($k = $i; $k < $n; $k++) {
                    $v = $tokens[$k];
                    if ($v === '{') break;
                    if ($v === ';') throw new RuntimeException('Target has no body');
                    if (is_array($v) && $v[0] === T_VARIABLE) $params[$v[1]] = true;
                    $out .= is_array($v) ? $v[1] : $v;
                }
                $out .= '{'; $body = []; $level = 1;
                for ($k++; $k < $n; $k++) {
                    $v = $tokens[$k];
                    if ($v === '{' || (is_array($v) && in_array($v[0], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true))) $level++;
                    if ($v === '}' && --$level === 0) break;
                    $body[] = $v;
                }
                if ($level !== 0) throw new RuntimeException('Unclosed target');
                $map = []; $reserved = $params + array_fill_keys(['$this', '$_GET', '$_POST', '$_SERVER', '$_COOKIE', '$_SESSION', '$_REQUEST', '$_ENV', '$_FILES', '$GLOBALS'], true);
                foreach ($body as $v) {
                    if (is_array($v) && in_array($v[0], [T_GLOBAL, T_FUNCTION, T_FN, T_DOLLAR_OPEN_CURLY_BRACES, T_INCLUDE, T_INCLUDE_ONCE, T_REQUIRE, T_REQUIRE_ONCE, T_EVAL], true)) throw new RuntimeException('Unsupported scope in ' . $name);
                    if (is_array($v) && $v[0] === T_STRING && in_array(strtolower($v[1]), ['compact', 'extract', 'get_defined_vars'], true)) throw new RuntimeException('Dynamic variables in ' . $name);
                    if ($v === '$') throw new RuntimeException('Variable variables unsupported');
                    if (is_array($v) && $v[0] === T_VARIABLE && !isset($reserved[$v[1]])) $map[$v[1]] ??= '$v_' . substr(hash('sha256', $name . ':' . $v[1]), 0, 16);
                }
                foreach ($map as $new) if (isset($reserved[$new]) || str_contains($source, $new)) throw new RuntimeException('Variable collision');
                foreach ($body as $v) {
                    if (!is_array($v)) { $out .= $v; continue; }
                    $out .= match ($v[0]) { T_VARIABLE => $map[$v[1]] ?? $v[1], T_COMMENT, T_DOC_COMMENT => '', T_WHITESPACE => ' ', default => $v[1] };
                }
                $out .= '}'; $i = $k; continue;
            }
        }
        if ($s === '{' || (is_array($t) && in_array($t[0], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true))) {
            $depth++;
            if ($pendingClass) { $classDepth = $depth; $pendingClass = false; }
        }
        if ($s === '}') { if ($classDepth === $depth) $classDepth = null; $depth--; }
        $out .= $s;
    }
    if (count($seen) !== count(TARGETS)) throw new RuntimeException('Expected exactly four target methods');
    token_get_all($out, TOKEN_PARSE);
    return $out;
}
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    if ($argc !== 3 || realpath($argv[1]) === realpath($argv[2])) throw new RuntimeException('Usage: php obfuscate.php source.php separate-output.php');
    $result = transformLicense(file_get_contents($argv[1]));
    if (file_put_contents($argv[2], $result) === false) throw new RuntimeException('Cannot write output');
}
