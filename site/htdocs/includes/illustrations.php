<?php
declare(strict_types=1);

/** Self-made SVG illustrations (own work — no copyrighted images, DD-03). */

function avatar_svg(string $initial): string
{
    $initial = e(mb_substr($initial, 0, 1));
    return <<<SVG
<svg class="illus illus--avatar" viewBox="0 0 200 200" role="img" aria-hidden="true" focusable="false">
  <defs>
    <linearGradient id="avg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#FFE4EE"/><stop offset="1" stop-color="#F48FB1"/>
    </linearGradient>
  </defs>
  <circle cx="100" cy="100" r="92" fill="url(#avg)"/>
  <circle cx="100" cy="100" r="92" fill="none" stroke="#fff" stroke-width="6"/>
  <text x="100" y="128" text-anchor="middle" font-size="86" font-weight="700" fill="#C2185B" font-family="ui-rounded, 'SF Pro Rounded', system-ui, sans-serif">{$initial}</text>
  <path d="M152 40l4 12 12 4-12 4-4 12-4-12-12-4 12-4z" fill="#fff"/>
  <path d="M44 140l3 8 8 3-8 3-3 8-3-8-8-3 8-3z" fill="#fff"/>
</svg>
SVG;
}

/** A friendly cartoon cat (generic, not a known character). */
function cat_svg(): string
{
    return <<<'SVG'
<svg class="illus illus--cat" viewBox="0 0 220 200" role="img" aria-hidden="true" focusable="false">
  <ellipse cx="110" cy="186" rx="70" ry="8" fill="#FFE4EE"/>
  <path d="M168 150c26-6 34-34 20-46" fill="none" stroke="#2E2A32" stroke-width="7" stroke-linecap="round"/>
  <ellipse cx="110" cy="148" rx="58" ry="40" fill="#fff" stroke="#2E2A32" stroke-width="5"/>
  <path d="M58 70L66 22l34 26z" fill="#fff" stroke="#2E2A32" stroke-width="5" stroke-linejoin="round"/>
  <path d="M162 70l-8-48-34 26z" fill="#fff" stroke="#2E2A32" stroke-width="5" stroke-linejoin="round"/>
  <path d="M70 58l3-22 15 12z" fill="#F48FB1"/>
  <path d="M150 58l-3-22-15 12z" fill="#F48FB1"/>
  <ellipse cx="110" cy="88" rx="58" ry="48" fill="#fff" stroke="#2E2A32" stroke-width="5"/>
  <ellipse cx="88" cy="86" rx="6" ry="8" fill="#2E2A32"/>
  <ellipse cx="132" cy="86" rx="6" ry="8" fill="#2E2A32"/>
  <circle cx="90" cy="83" r="2" fill="#fff"/><circle cx="134" cy="83" r="2" fill="#fff"/>
  <path d="M104 100h12l-6 7z" fill="#C2185B"/>
  <path d="M110 107c-2 6-10 7-13 2M110 107c2 6 10 7 13 2" fill="none" stroke="#2E2A32" stroke-width="3" stroke-linecap="round"/>
  <ellipse cx="74" cy="104" rx="9" ry="5" fill="#FFD6E5"/><ellipse cx="146" cy="104" rx="9" ry="5" fill="#FFD6E5"/>
  <path d="M60 96l-24-4M60 104l-24 4M160 96l24-4M160 104l24 4" stroke="#2E2A32" stroke-width="2.5" stroke-linecap="round"/>
  <path d="M96 40c4 4 8 4 12 0M112 40c4 4 8 4 12 0" fill="none" stroke="#F48FB1" stroke-width="3" stroke-linecap="round"/>
  <ellipse cx="88" cy="184" rx="14" ry="8" fill="#fff" stroke="#2E2A32" stroke-width="4"/>
  <ellipse cx="132" cy="184" rx="14" ry="8" fill="#fff" stroke="#2E2A32" stroke-width="4"/>
  <path d="M150 30c3-6 11-6 12 0 1 5-6 9-6 9s-7-4-6-9z" fill="#C2185B"/>
</svg>
SVG;
}

/** Vinyl record with a coloured label and a generic music icon in the middle. */
function vinyl_svg(string $labelColor, string $iconId, string $class = ''): string
{
    $c = e($labelColor);
    $i = e($iconId);
    $cls = e(trim('illus illus--vinyl ' . $class));
    return <<<SVG
<svg class="{$cls}" viewBox="0 0 200 200" aria-hidden="true" focusable="false">
  <circle cx="100" cy="100" r="96" fill="#2E2A32"/>
  <circle cx="100" cy="100" r="84" fill="none" stroke="#4a4450" stroke-width="2"/>
  <circle cx="100" cy="100" r="72" fill="none" stroke="#4a4450" stroke-width="2"/>
  <circle cx="100" cy="100" r="60" fill="none" stroke="#4a4450" stroke-width="2"/>
  <path d="M40 60a70 70 0 0130-26" fill="none" stroke="#ffffff" stroke-opacity=".25" stroke-width="6" stroke-linecap="round"/>
  <circle cx="100" cy="100" r="40" fill="{$c}"/>
  <svg x="78" y="78" width="44" height="44" viewBox="0 0 24 24" color="#ffffff"><use href="#i-{$i}"/></svg>
  <circle cx="100" cy="100" r="4" fill="#2E2A32"/>
</svg>
SVG;
}
