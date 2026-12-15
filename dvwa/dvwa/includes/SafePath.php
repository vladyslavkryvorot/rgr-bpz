<?php

final class SafePath
{

    private const SEGMENT_RE = '/^[a-z0-9_]{1,32}$/';

    public static function resolveInclude(string $requested, string $baseDir, array $allowlist): ?string
    {
        if (!self::looksLikePlainRelativeName($requested)) {
            self::log('include', $requested, 'rejected: scheme/absolute/traversal/control chars');
            return null;
        }
        if (!in_array($requested, $allowlist, true)) {
            self::log('include', $requested, 'rejected: not in allowlist');
            return null;
        }
        return self::within($baseDir, $requested);
    }

    public static function isSecurityLevel(string $value): bool
    {
        return in_array($value, ['low', 'medium', 'high', 'impossible'], true);
    }

    public static function isModuleId(string $id, string $vulnRoot, string $subdir): bool
    {
        return self::isSafeSegment($id) && is_dir($vulnRoot . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $subdir);
    }

    public static function isSafeSegment(string $value): bool
    {
        return preg_match(self::SEGMENT_RE, $value) === 1;
    }

    public static function within(string $baseDir, string $relative): ?string
    {
        $base = realpath($baseDir);
        if ($base === false || !self::looksLikePlainRelativeName($relative)) {
            return null;
        }
        $candidate = realpath($base . DIRECTORY_SEPARATOR . $relative);
        if ($candidate === false || !is_file($candidate)) {
            return null;
        }
        if (strncmp($candidate, $base . DIRECTORY_SEPARATOR, strlen($base) + 1) !== 0) {
            self::log('path', $relative, 'rejected: outside base directory');
            return null;
        }
        return $candidate;
    }

    private static function looksLikePlainRelativeName(string $value): bool
    {
        if ($value === '' || strlen($value) > 255) {
            return false;
        }
        if (preg_match('/[\x00-\x1f\x7f\\\\%]/', $value)) {
            return false;
        }
        if (preg_match('#^[a-z][a-z0-9+.\-]*:#i', $value)) {
            return false;
        }
        if ($value[0] === '/' || $value[0] === '~') {
            return false;
        }
        foreach (explode('/', $value) as $segment) {
            if ($segment === '..' || $segment === '.' || $segment === '') {
                return false;
            }
        }
        return true;
    }

    private static function log(string $op, string $value, string $decision): void
    {
        $user = function_exists('dvwaCurrentUser') ? (string) @dvwaCurrentUser() : '-';
        error_log(sprintf('[rgr-security] op=%s user=%s value=%s %s',
            $op, $user, json_encode(substr($value, 0, 200), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE), $decision));
    }
}
