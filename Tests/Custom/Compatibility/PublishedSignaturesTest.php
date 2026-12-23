<?php

declare(strict_types=1);

namespace Factuarea\Sdk\Tests\Custom\Compatibility;

use FilesystemIterator;
use PhpToken;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Callers pass arguments by position, so a released constructor or method keeps
 * every argument where it was: anything new goes at the end and has a default.
 *
 * `published-signatures.txt` lists the argument names of each public method of
 * `src/` as of the last release, with `=` marking the ones that have a default.
 * When the generator places a new optional property in the middle, move it with
 * `.speakeasy/overlays/append-new-arguments.yaml`. Refresh the list only when
 * preparing a release, and see docs/RELEASING.md.
 */
final class PublishedSignaturesTest extends TestCase
{
    private const SOURCES = __DIR__.'/../../../src';

    private const REFERENCE = __DIR__.'/published-signatures.txt';

    public function test_no_released_argument_has_moved(): void
    {
        $current = self::signatures();

        if (getenv('UPDATE_PUBLISHED_SIGNATURES') === '1') {
            file_put_contents(self::REFERENCE, self::render($current));
        }

        $released = file(self::REFERENCE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $this->assertNotEmpty($released);

        $broken = [];
        foreach ($released as $line) {
            [$method, $list] = explode(' ', $line, 2) + [1 => ''];
            $before = $list === '' ? [] : explode(',', $list);
            $now = $current[$method] ?? null;

            if ($now === null) {
                $broken[] = "$method was removed or renamed";

                continue;
            }

            foreach ($before as $position => $argument) {
                $found = $now[$position] ?? 'nothing';
                // Gaining a default is compatible; losing it or moving is not.
                if ($found !== $argument && $found !== $argument.'=') {
                    $broken[] = sprintf('%s: argument %d was %s and is now %s', $method, $position + 1, $argument, $found);

                    continue 2;
                }
            }

            foreach (array_slice($now, count($before)) as $argument) {
                if (! str_ends_with($argument, '=')) {
                    $broken[] = "$method: the new argument $argument has no default";
                }
            }
        }

        $this->assertSame([], $broken, 'Released signatures changed: '.PHP_EOL.implode(PHP_EOL, $broken));
    }

    /**
     * @return array<string, list<string>> "Folder/Class::method" to its argument names
     */
    private static function signatures(): array
    {
        $signatures = [];
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(self::SOURCES, FilesystemIterator::SKIP_DOTS));

        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $folder = str_replace(DIRECTORY_SEPARATOR, '/', substr($file->getPath().DIRECTORY_SEPARATOR, strlen(self::SOURCES) + 1));
            $class = '';
            $tokens = array_values(array_filter(
                PhpToken::tokenize((string) file_get_contents($file->getPathname())),
                static fn (PhpToken $token): bool => ! $token->is([T_WHITESPACE, T_COMMENT, T_DOC_COMMENT]),
            ));

            foreach ($tokens as $index => $token) {
                // A file may declare more than one class (`Options` and its builder).
                if ($token->is([T_CLASS, T_INTERFACE, T_TRAIT, T_ENUM]) && $tokens[$index + 1]->is(T_STRING)) {
                    $class = $folder.$tokens[$index + 1]->text;
                } elseif ($token->is(T_FUNCTION) && self::isPublic($tokens, $index)) {
                    $signatures["$class::{$tokens[$index + 1]->text}"] = self::arguments($tokens, $index + 2);
                }
            }
        }

        ksort($signatures);

        return $signatures;
    }

    /**
     * @param  list<PhpToken>  $tokens
     */
    private static function isPublic(array $tokens, int $function): bool
    {
        for ($i = $function - 1; $i >= 0 && $tokens[$i]->is([T_PUBLIC, T_STATIC, T_FINAL, T_ABSTRACT]); $i--) {
            if ($tokens[$i]->is(T_PUBLIC)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<PhpToken>  $tokens
     * @return list<string>
     */
    private static function arguments(array $tokens, int $open): array
    {
        $arguments = [];
        $depth = 0;

        for ($i = $open, $count = count($tokens); $i < $count; $i++) {
            $token = $tokens[$i];

            if ($token->is(['(', '[', '{', T_ATTRIBUTE])) {
                $depth++;
            } elseif ($token->is([')', ']', '}'])) {
                if (--$depth === 0) {
                    break;
                }
            } elseif ($depth === 1 && $token->is(T_VARIABLE)) {
                $arguments[] = substr($token->text, 1);
            } elseif ($depth === 1 && $token->is('=') && $arguments !== []) {
                $arguments[count($arguments) - 1] .= '=';
            }
        }

        return $arguments;
    }

    /**
     * @param  array<string, list<string>>  $signatures
     */
    private static function render(array $signatures): string
    {
        $lines = [];
        foreach ($signatures as $method => $arguments) {
            $lines[] = rtrim($method.' '.implode(',', $arguments));
        }

        return implode("\n", $lines)."\n";
    }
}
