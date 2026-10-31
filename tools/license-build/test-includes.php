<?php
declare(strict_types=1);
require __DIR__ . '/obfuscate-includes.php';
// Execute a representative fixture before/after to check literal bytes,
// interpolation, closures, comments, heredoc, namespace and magic line numbers.
$fixture = <<<'CODE'
<?php
namespace Fixture;
/** Keep reflection docs. */
function run(string $input = 'default'): array {
    // The next expression must not change line number.
    $quoted = 'it\'s a \\ path and $literal';
    $raw = 'unknown\q\n';
    $unicode = 'Indonesia: ✓';
    $interpolated = "hi {$input}";
    $closure = fn($x) => ['key' => $x];
    $heredoc = <<<'TEXT'
untouched $body
TEXT;
    return [$quoted, $raw, $unicode, $interpolated, $closure('ok'), $heredoc, __LINE__];
}
echo json_encode(run(), JSON_THROW_ON_ERROR);
CODE;
$output = transformIncludes($fixture);
if ($output === $fixture) throw new RuntimeException('Fixture unchanged');
$files = [tempnam(sys_get_temp_dir(), 'tgr-before-'), tempnam(sys_get_temp_dir(), 'tgr-after-')];
try {
    file_put_contents($files[0], $fixture); file_put_contents($files[1], $output);
    $results = [];
    foreach ($files as $file) {
        exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($file), $lines, $status);
        if ($status !== 0) throw new RuntimeException('Fixture execution failed');
        $results[] = implode("\n", $lines); $lines = [];
    }
    if ($results[0] !== $results[1]) throw new RuntimeException('Fixture behavior differs');
} finally { foreach ($files as $file) unlink($file); }
echo "PASS: includes literal/closure/heredoc/interpolation/line-number fixture.\n";
