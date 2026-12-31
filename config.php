<?php
declare(strict_types=1);

/*
 * MIDNIGHT 2027 CONFIGURATION
 * 1) Change the shared access code below.
 * 2) Change ADMIN_KEY to a long private value.
 * 3) Keep this file on the server; never share it.
 */
const ACCESS_CODE_HASH = '$2y$12$0d31pSSwgvJz/xET7VlEL.Kzi8rYLpWfa727n5ReqxBRjP6JigZ7K';
const ADMIN_KEY = 'VaJE-r0Fua3K9GbILzNo01LTJ_HV7lV8yshczA';
const UNLOCK_AT = '2027-01-01 00:00:00';
const TIMEZONE = 'Asia/Jakarta';

date_default_timezone_set(TIMEZONE);

function is_unlocked(): bool {
    $now = new DateTimeImmutable('now', new DateTimeZone(TIMEZONE));
    $unlock = new DateTimeImmutable(UNLOCK_AT, new DateTimeZone(TIMEZONE));
    return $now >= $unlock;
}
