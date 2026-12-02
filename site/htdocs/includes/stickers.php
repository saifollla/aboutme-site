<?php
declare(strict_types=1);

/**
 * Self-drawn sticker artwork for the hero (DD-29). Own work — no logos or copyrighted art.
 * The white die-cut outline and shadow are added in CSS (components/sticker.css), so the
 * SVGs only contain the coloured shapes. Text on stickers is limited to names/numbers that
 * are the same in every language; the translated label is on the surrounding link.
 */

const STICKER_COLORS = [
    'plum' => '#4A1D3A',
    'rose' => '#C2185B',
    'candy' => '#F48FB1',
    'lilac' => '#8E44AD',
    'peach' => '#FFD3C2',
    'soft' => '#FFE4EE',
];

function sticker_svg(string $name): string
{
    $c = STICKER_COLORS;
    $font = "font-family=\"Lora, Georgia, serif\" font-weight=\"700\"";
    switch ($name) {
        case 'kbtu': // graduation cap + banner
            return <<<SVG
<svg viewBox="0 0 220 180" aria-hidden="true" focusable="false">
  <path d="M52 84v34c0 20 116 20 116 0V84l-58 24z" fill="#6B2D5C"/>
  <path d="M110 22l100 40-100 40L10 62z" fill="{$c['plum']}"/>
  <path d="M110 62l70 8v44" fill="none" stroke="{$c['candy']}" stroke-width="5" stroke-linecap="round"/>
  <circle cx="180" cy="120" r="9" fill="{$c['candy']}"/>
  <g transform="rotate(-6 110 150)">
    <rect x="34" y="128" width="152" height="44" rx="10" fill="{$c['rose']}"/>
    <text x="110" y="159" text-anchor="middle" {$font} font-size="28" fill="#fff" letter-spacing="3">KBTU</text>
  </g>
</svg>
SVG;
        case 'android': // phone with code on screen
            return <<<SVG
<svg viewBox="0 0 180 230" aria-hidden="true" focusable="false">
  <rect x="34" y="8" width="112" height="190" rx="22" fill="{$c['lilac']}"/>
  <rect x="46" y="30" width="88" height="142" rx="8" fill="{$c['soft']}"/>
  <rect x="74" y="16" width="32" height="6" rx="3" fill="#B57ED0"/>
  <text x="90" y="98" text-anchor="middle" {$font} font-size="38" fill="{$c['rose']}">&lt;/&gt;</text>
  <rect x="58" y="116" width="52" height="7" rx="3.5" fill="{$c['candy']}"/>
  <rect x="58" y="131" width="64" height="7" rx="3.5" fill="#D9B3E6"/>
  <rect x="58" y="146" width="40" height="7" rx="3.5" fill="{$c['candy']}"/>
  <g transform="rotate(5 90 205)">
    <rect x="18" y="186" width="144" height="38" rx="10" fill="{$c['plum']}"/>
    <text x="90" y="212" text-anchor="middle" {$font} font-size="21" fill="#fff">Android dev</text>
  </g>
</svg>
SVG;
        case 'ielts': // rosette badge
            $points = [];
            for ($i = 0; $i < 48; $i++) {
                $r = $i % 2 === 0 ? 78 : 68;
                $a = M_PI * 2 * $i / 48;
                $points[] = round(100 + $r * sin($a), 1) . ',' . round(92 - $r * cos($a), 1);
            }
            $star = implode(' ', $points);
            return <<<SVG
<svg viewBox="0 0 200 230" aria-hidden="true" focusable="false">
  <path d="M62 150l-22 70 30-14 18 26 18-72z" fill="{$c['rose']}"/>
  <path d="M138 150l22 70-30-14-18 26-18-72z" fill="{$c['rose']}"/>
  <polygon points="{$star}" fill="{$c['candy']}"/>
  <circle cx="100" cy="92" r="58" fill="{$c['plum']}"/>
  <circle cx="100" cy="92" r="50" fill="none" stroke="{$c['candy']}" stroke-width="2" stroke-dasharray="4 5"/>
  <text x="100" y="74" text-anchor="middle" {$font} font-size="17" fill="#fff" letter-spacing="4">IELTS</text>
  <text x="100" y="120" text-anchor="middle" {$font} font-size="46" fill="#fff">7.0</text>
</svg>
SVG;
        case 'gta': // game controller + banner
            return <<<SVG
<svg viewBox="0 0 230 190" aria-hidden="true" focusable="false">
  <path d="M60 40h110c30 0 52 22 54 52l4 44c2 26-26 40-44 22l-24-24H70l-24 24c-18 18-46 4-44-22l4-44c2-30 24-52 54-52z" fill="{$c['rose']}"/>
  <path d="M58 78v40M38 98h40" stroke="#fff" stroke-width="11" stroke-linecap="round"/>
  <circle cx="160" cy="84" r="9" fill="{$c['soft']}"/>
  <circle cx="182" cy="104" r="9" fill="{$c['candy']}"/>
  <circle cx="138" cy="104" r="9" fill="{$c['candy']}"/>
  <circle cx="160" cy="124" r="9" fill="{$c['soft']}"/>
  <g transform="rotate(-7 115 30)">
    <rect x="52" y="6" width="126" height="44" rx="10" fill="{$c['plum']}"/>
    <text x="115" y="37" text-anchor="middle" {$font} font-size="26" fill="#fff">GTA 6</text>
  </g>
</svg>
SVG;
        case 'concert': // ticket stub
            return <<<SVG
<svg viewBox="0 0 250 140" aria-hidden="true" focusable="false">
  <path d="M14 14h222v36a20 20 0 000 40v36H14V90a20 20 0 000-40z" fill="{$c['peach']}"/>
  <path d="M182 20v100" stroke="{$c['rose']}" stroke-width="3" stroke-dasharray="7 6"/>
  <text x="96" y="62" text-anchor="middle" {$font} font-size="34" fill="{$c['rose']}" letter-spacing="2">LIVE</text>
  <text x="96" y="92" text-anchor="middle" {$font} font-size="19" fill="{$c['plum']}" letter-spacing="3">ISTANBUL</text>
  <path d="M96 102l4 9 10 1-7 7 2 10-9-5-9 5 2-10-7-7 10-1z" fill="{$c['rose']}"/>
  <text x="210" y="70" text-anchor="middle" {$font} font-size="13" fill="{$c['plum']}" transform="rotate(-90 210 70)" letter-spacing="2">ADMIT ONE</text>
</svg>
SVG;
        case 'music': // vinyl + "on repeat" banner
            return vinyl_svg($c['rose'], 'heart', 'sticker-vinyl')
                . <<<SVG
<svg class="sticker__banner" viewBox="0 0 200 50" aria-hidden="true" focusable="false">
  <g transform="rotate(-4 100 25)">
    <rect x="12" y="6" width="176" height="38" rx="10" fill="{$c['plum']}"/>
    <text x="100" y="32" text-anchor="middle" font-family="Lora, Georgia, serif" font-style="italic" font-weight="700" font-size="22" fill="#fff">on repeat ♥</text>
  </g>
</svg>
SVG;
    }
    throw new InvalidArgumentException('Unknown sticker: ' . $name);
}

/** Hand-drawn doodles between the stickers (decorative). */
function doodle_svg(string $name): string
{
    $c = STICKER_COLORS;
    switch ($name) {
        case 'initials': // "A ♥ S" — Aizere loves Snoopie
            return <<<SVG
<svg class="doodle doodle--initials" viewBox="0 0 220 120" aria-hidden="true" focusable="false">
  <text x="18" y="86" font-family="Lora, Georgia, serif" font-style="italic" font-size="64" fill="{$c['candy']}">A</text>
  <path d="M110 92c-34-22-40-50-22-58 10-4 20 4 22 14 2-10 12-18 22-14 18 8 12 36-22 58z" fill="none" stroke="{$c['candy']}" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
  <text x="152" y="86" font-family="Lora, Georgia, serif" font-style="italic" font-size="64" fill="{$c['candy']}">S</text>
  <path d="M60 104c40 10 90 8 130-6m-10-8l12 8-12 6" fill="none" stroke="{$c['candy']}" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
SVG;
        case 'swoosh': // underline stroke for the name
            return <<<SVG
<svg class="doodle doodle--swoosh" viewBox="0 0 400 24" preserveAspectRatio="none" aria-hidden="true" focusable="false">
  <path d="M6 16C90 6 230 2 394 10" fill="none" stroke="{$c['rose']}" stroke-width="7" stroke-linecap="round"/>
</svg>
SVG;
        case 'sparkles':
            return <<<SVG
<svg class="doodle doodle--sparkles" viewBox="0 0 120 80" aria-hidden="true" focusable="false">
  <path d="M30 10l5 16 16 5-16 5-5 16-5-16-16-5 16-5z" fill="{$c['rose']}"/>
  <path d="M90 36l3 9 9 3-9 3-3 9-3-9-9-3 9-3z" fill="{$c['candy']}"/>
  <path d="M70 6l2 6 6 2-6 2-2 6-2-6-6-2 6-2z" fill="{$c['lilac']}"/>
</svg>
SVG;
    }
    throw new InvalidArgumentException('Unknown doodle: ' . $name);
}
