<?php
declare(strict_types=1);
require __DIR__ . '/obfuscate.php';
$source = file_get_contents(__DIR__ . '/../../includes/features/class-tigerroi-license.php');
$output = transformLicense($source);
if ($source === $output) throw new RuntimeException('No transformation');
// Reflection checks preserve every method signature. Replacing method bodies by a
// marker then compares all remaining bytes, including callbacks and other methods.
function maskBodies(string $code): string {
    $tokens = token_get_all($code, TOKEN_PARSE); $out = '';
    for ($i = 0; $i < count($tokens); $i++) {
        $t = $tokens[$i];
        if (is_array($t) && $t[0] === T_FUNCTION) {
            $j = $i + 1;
            while (is_array($tokens[$j]) && $tokens[$j][0] === T_WHITESPACE) $j++;
            if (is_array($tokens[$j]) && in_array($tokens[$j][1], TARGETS, true)) {
                while ($tokens[$i] !== '{') { $out .= is_array($tokens[$i]) ? $tokens[$i][1] : $tokens[$i]; $i++; }
                $out .= '{BODY}'; $depth = 1;
                while ($depth && ++$i < count($tokens)) {
                    $v = $tokens[$i];
                    if ($v === '{' || (is_array($v) && in_array($v[0], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true))) $depth++;
                    if ($v === '}') $depth--;
                }
                continue;
            }
        }
        $out .= is_array($t) ? $t[1] : $t;
    }
    return $out;
}
if (maskBodies($source) !== maskBodies($output)) throw new RuntimeException('Non-target bytes changed');
foreach ([str_replace('function perform_activation(', 'function renamed_activation(', $source), str_replace('$cached = get_transient', '$cached = compact("cached"); $cached = get_transient', $source)] as $bad) {
    try { transformLicense($bad); } catch (RuntimeException $e) { continue; }
    throw new RuntimeException('Unsafe or missing target accepted');
}
echo "PASS: signatures/non-target bytes preserved; missing targets and dynamic variables rejected.\n";
