<?php
declare(strict_types=1);

const VERSION = '1.0.0';
const NAME = 'lang-php';

function fib(int $n): array
{
    $count = max(0, min($n, 50));
    $out = [];
    $a = 0;
    $b = 1;
    for ($i = 0; $i < $count; $i++) {
        $out[] = $a;
        [$a, $b] = [$b, $a + $b];
    }
    return $out;
}

function primes(int $rawLimit): array
{
    $limit = max(2, min($rawLimit, 200));
    $sieve = array_fill(0, $limit + 1, true);
    $sieve[0] = false;
    $sieve[1] = false;
    for ($p = 2; $p * $p <= $limit; $p++) {
        if (!$sieve[$p]) {
            continue;
        }
        for ($m = $p * $p; $m <= $limit; $m += $p) {
            $sieve[$m] = false;
        }
    }
    $out = [];
    for ($i = 2; $i <= $limit; $i++) {
        if ($sieve[$i]) {
            $out[] = $i;
        }
    }
    return $out;
}

function parseIntOr(string $value, int $fallback): int
{
    return preg_match('/^-?\d+$/', $value) ? (int) $value : $fallback;
}

function usage(): string
{
    return implode("\n", [
        'Sunset Polyglot - PHP CLI v' . VERSION,
        'Usage: php index.php <command> [arg]',
        'Commands:',
        '  hello [name]    Greet someone',
        '  fib [n]         First n Fibonacci numbers (default 10)',
        '  primes [limit]  Primes up to limit (default 30)',
        '  version         Show CLI version',
    ]);
}

$cmd = $argv[1] ?? 'help';
$arg = $argv[2] ?? '';

switch ($cmd) {
    case 'hello':
        echo 'Hello, ' . ($arg !== '' ? $arg : 'world') . "! Welcome to PHP x Sunset Polyglot.\n";
        break;
    case 'fib':
        echo implode(' ', fib(parseIntOr($arg, 10))) . "\n";
        break;
    case 'primes':
        echo implode(' ', primes(parseIntOr($arg, 30))) . "\n";
        break;
    case 'version':
        echo NAME . ' v' . VERSION . " - sunsetcomp\n";
        break;
    default:
        echo usage() . "\n";
}
