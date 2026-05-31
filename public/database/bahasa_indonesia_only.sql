-- SQL patch khusus bahasa Indonesia
-- Aman untuk database existing: tidak ada DROP/TRUNCATE/DELETE

SET NAMES utf8mb4;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;

-- 1) Pastikan bahasa Indonesia ada di tabel languages
INSERT INTO `languages` (`name`, `code`, `is_default`, `rtl`, `created_at`, `updated_at`)
SELECT 'Bahasa Indonesia', 'id', 1, 0, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM `languages` WHERE `code` = 'id'
);

SET @indo_id := (
    SELECT `id`
    FROM `languages`
    WHERE `code` = 'id'
    ORDER BY `is_default` DESC, `id` ASC
    LIMIT 1
);

-- 2) Set Bahasa Indonesia sebagai default global
UPDATE `languages` SET `is_default` = 0;

UPDATE `languages`
SET `name` = 'Bahasa Indonesia',
    `code` = 'id',
    `rtl` = 0,
    `is_default` = 1,
    `updated_at` = NOW()
WHERE `id` = @indo_id;

-- 3) Arahkan setting global ke language Indonesia
UPDATE `basic_settings`
SET `language_id` = @indo_id
WHERE `language_id` IS NOT NULL;

UPDATE `basic_extendeds`
SET `language_id` = @indo_id
WHERE `language_id` IS NOT NULL;

-- 4) Konversi user language default ke Indonesia (tanpa hapus bahasa lain)
UPDATE `user_languages`
SET `name` = 'Bahasa Indonesia',
    `code` = 'id',
    `rtl` = 0,
    `updated_at` = NOW()
WHERE `code` = 'en';

-- Reset default per user, lalu set 1 default lagi per user
UPDATE `user_languages`
SET `is_default` = 0
WHERE `user_id` IS NOT NULL;

UPDATE `user_languages` ul
INNER JOIN (
    SELECT `user_id`, MIN(`id`) AS `default_id`
    FROM `user_languages`
    WHERE `user_id` IS NOT NULL
    GROUP BY `user_id`
) d ON d.`default_id` = ul.`id`
SET ul.`is_default` = 1,
    ul.`name` = 'Bahasa Indonesia',
    ul.`code` = 'id',
    ul.`rtl` = 0,
    ul.`updated_at` = NOW();

-- 5) Fallback kamus aman (tanpa LOAD_FILE / tanpa FILE privilege)
-- Jika ada baris id dengan keywords kosong, salin dari baris lama user yang sama.
UPDATE `user_languages` ul
INNER JOIN (
    SELECT t.`user_id`, t.`id`, t.`keywords`
    FROM `user_languages` t
    INNER JOIN (
        SELECT `user_id`, MIN(`id`) AS `src_id`
        FROM `user_languages`
        WHERE `keywords` IS NOT NULL AND `keywords` <> ''
        GROUP BY `user_id`
    ) s ON s.`src_id` = t.`id`
) src ON src.`user_id` = ul.`user_id`
SET ul.`keywords` = src.`keywords`,
    ul.`updated_at` = NOW()
WHERE ul.`code` = 'id'
  AND (ul.`keywords` IS NULL OR ul.`keywords` = '');

COMMIT;
