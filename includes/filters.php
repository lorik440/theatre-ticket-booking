<?php
// Funksione për leximin dhe validimin e të dhënave të hyrjes.

// Lexo një fushë teksti nga POST (ose array tjetër) dhe heq hapësirat anësore.
function field(string $key, ?array $source = null): string
{
    $v = ($source ?? $_POST)[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

// Validizo dhe kthe një numër të plotë pozitiv; kthe 0 nëse nuk është i vlefshëm.
function number(mixed $value, int $max = 2147483647): int
{
    if (!is_string($value) && !is_int($value)) {
        return 0;
    }
    return filter_var($value, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => $max],
    ]) ?: 0;
}

// Kontrollo nëse fjalëkalimi plotëson kushtet minimale (8–72 bajte, pa null-byte).
function validPassword(mixed $password): bool
{
    return is_string($password)
        && mb_strlen($password) >= 8
        && strlen($password) <= 72
        && !str_contains($password, "\0");
}

// Kontrollo nëse data e lindjes është e vlefshme dhe jo në të ardhmen.
function validBirth(string $date): bool
{
    if (!preg_match('/^([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})$/D', $date, $parts)) {
        return false;
    }
    return checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])
        && $date <= date('Y-m-d');
}

// Kontrollo nëse përdoruesi ka moshën e nevojshme për ditën e shfaqjes.
function oldEnough(?string $birth, array $show): bool
{
    if (!$birth || !validBirth($birth)) {
        return false;
    }
    $day = new DateTimeImmutable(substr($show['data_ora'], 0, 10));
    return (new DateTimeImmutable($birth))->diff($day)->y >= (int) $show['mosha_min'];
}

// Kontrollo nëse emaili është i vlefshëm dhe brenda kufirit të gjatësisë.
function emailValid(mixed $email): bool
{
    return strlen($email) <= 150 && filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Kontrollo nëse një tekst nuk është bosh dhe nuk e kalon gjatësinë maksimale.
function validText(mixed $value, int $limit): bool
{
    return $value !== '' && mb_strlen($value) <= $limit;
}
