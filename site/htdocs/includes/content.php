<?php
declare(strict_types=1);

/**
 * Page content that is data rather than text (texts live in lang/*.json).
 * Edit here to change artists or fun facts — the templates don't need to change.
 */
return [
    // Top artists (FR-03). Spotify artist IDs verified on open.spotify.com.
    // "icon" = symbol id in partials/icons.php (generic icons — no copyrighted artwork, DD-03).
    'artists' => [
        ['key' => 'eminem',    'name' => 'Eminem',        'spotify' => '7dGJo4pcD2V6oG8kP0tJRR', 'color' => '#C2185B', 'icon' => 'mic'],
        ['key' => 'beatles',   'name' => 'The Beatles',   'spotify' => '3WrFJ7ztbogyGnTHbHJFl2', 'color' => '#E86A92', 'icon' => 'guitar'],
        ['key' => 'pinkfloyd', 'name' => 'Pink Floyd',    'spotify' => '0k17h0D3J5VfsdmQ1iZtE9', 'color' => '#AD1457', 'icon' => 'moon'],
        ['key' => 'elvis',     'name' => 'Elvis Presley', 'spotify' => '43ZHCT0cAZBISjO8DG9PnE', 'color' => '#D6336C', 'icon' => 'crown'],
        ['key' => 'tupac',     'name' => '2Pac',          'spotify' => '1ZwdS5xdxEREPySFridCfh', 'color' => '#880E4F', 'icon' => 'rose'],
    ],

    // Hero stickers (DD-29): artwork in includes/stickers.php, label key sticker.<id>,
    // "target" = the tab that opens when the sticker is clicked.
    'stickers' => [
        'left'  => [
            ['id' => 'kbtu',    'target' => 'experience'],
            ['id' => 'ielts',   'target' => 'achievements'],
            ['id' => 'snoopie', 'target' => 'interests'],
        ],
        'right' => [
            ['id' => 'android', 'target' => 'experience'],
            ['id' => 'concert', 'target' => 'achievements'],
            ['id' => 'gta',     'target' => 'achievements'],
            ['id' => 'music',   'target' => 'interests'],
        ],
    ],

    // Work timeline (Experience tab). Texts: work.<key>.years/name/desc, tags: tag.<tag>.
    // No dates were given — add them in lang/*.json (work.<key>.years) when you want.
    'work' => [
        ['key' => 'android', 'icon' => 'phone', 'state' => 'current'],
        ['key' => 'tutor',   'icon' => 'book',  'state' => 'done', 'tags' => ['programming', 'english', 'math', 'ielts']],
    ],

    // Achievement flip cards (Achievements tab). Texts: ach.<key>.front/back. "fun" = labelled as a fun fact.
    'achievements' => [
        ['key' => 'ielts',   'sticker' => 'ielts'],
        ['key' => 'concert', 'sticker' => 'concert'],
        ['key' => 'gta',     'sticker' => 'gta', 'fun' => true],
    ],

    // Optional public photos: drop the file in and it replaces the illustration automatically.
    'photos' => [
        'me'     => 'assets/img/me.webp',
        'teaser' => 'assets/img/snoopie-teaser.webp',
    ],
];
