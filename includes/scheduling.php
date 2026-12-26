<?php
// Funksione për validimin e datave dhe kontrollin e konflikteve të sallës.

// Validizo dhe kthe një datë të ardhshme nga formati datetime-local; kthe null nëse nuk është e vlefshme.
function futureDate(string $value): ?DateTimeImmutable
{
    if (!preg_match('/^\d{4}-\d\d-\d\dT\d\d:\d\d$/D', $value)) {
        return null;
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value);

    if (!$date || $date->format('Y-m-d\TH:i') !== $value || $date->getTimestamp() <= time()) {
        return null;
    }

    return $date;
}

// Kontrollo nëse salla është e zënë nga një shfaqje tjetër në intervalin e dhënë.
// Parametri $except lejon të injorojë orarin që po redaktohet.
function hallBusy(string $hall, DateTimeImmutable $date, int $minutes, int $except = 0): bool
{
    $start = $date->format('Y-m-d H:i:s');
    $end   = $date->modify("+$minutes minutes")->format('Y-m-d H:i:s');

    return (bool) sql(
        'SELECT 1
         FROM shfaqjet s
         JOIN pjeset p ON p.id = s.pjesa_id
         WHERE s.salla = ?
           AND s.id <> ?
           AND s.data_ora < ?
           AND TIMESTAMPADD(MINUTE, p.kohezgjatja_min, s.data_ora) > ?
         LIMIT 1',
        [$hall, $except, $end, $start]
    )->fetchColumn();
}

// Kontrollo nëse rritja e kohëzgjatjes së një pjese do të shkaktonte mbivendosje me shfaqjet e tjera.
function durationConflict(int $playId, int $minutes): bool
{
    return (bool) sql(
        'SELECT 1
         FROM shfaqjet a
         JOIN shfaqjet b ON a.salla = b.salla
         WHERE a.pjesa_id = ?
           AND a.id <> b.id
           AND b.data_ora >= a.data_ora
           AND b.data_ora < TIMESTAMPADD(MINUTE, ?, a.data_ora)
           AND b.data_ora > NOW()
         LIMIT 1',
        [$playId, $minutes]
    )->fetchColumn();
}
