<?php
// Limit repeated password guesses from one client address.

function loginAttemptCount(bool $failed = false, bool $clear = false): int
{
    $path = __DIR__ . '/../data/login-attempts.json';
    $file = fopen($path, 'c+');
    if ($file === false || !flock($file, LOCK_EX)) {
        throw new RuntimeException('Could not open the login rate limit store.');
    }

    try {
        rewind($file);
        $records = json_decode(stream_get_contents($file), true);
        if (!is_array($records)) {
            $records = [];
        }

        $now = time();
        foreach ($records as $key => $record) {
            $blockedUntil = is_array($record) ? (int) ($record['blocked_until'] ?? 0) : 0;
            if (!is_array($record)
                || ($blockedUntil <= $now && ($now - (int) ($record['started'] ?? 0)) >= 900)) {
                unset($records[$key]);
            }
        }

        $key = hash('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
        if ($clear) {
            unset($records[$key]);
        } elseif ($failed) {
            $record = $records[$key] ?? ['started' => $now, 'count' => 0, 'blocked_until' => 0];
            $record['count'] = (int) ($record['count'] ?? 0) + 1;
            if ($record['count'] >= 5) {
                $record['blocked_until'] = $now + 900;
            }
            $records[$key] = $record;
        }

        if (count($records) > 2000) {
            uasort($records, static fn(array $a, array $b): int => ($a['started'] ?? 0) <=> ($b['started'] ?? 0));
            $records = array_slice($records, -2000, null, true);
        }

        rewind($file);
        ftruncate($file, 0);
        fwrite($file, json_encode($records, JSON_THROW_ON_ERROR));

        $record = $records[$key] ?? null;
        return is_array($record) && (int) ($record['blocked_until'] ?? 0) > $now
            ? (int) ($record['count'] ?? 0)
            : 0;
    } finally {
        flock($file, LOCK_UN);
        fclose($file);
    }
}

function loginBlocked(): bool
{
    return loginAttemptCount() > 0;
}

function recordLoginFailure(): void
{
    loginAttemptCount(failed: true);
}

function clearLoginFailures(): void
{
    loginAttemptCount(clear: true);
}
