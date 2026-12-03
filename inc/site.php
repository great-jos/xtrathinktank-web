<?php
// Single source of truth for site-wide navigation. Edit here, every page updates.
// 'href' is the clean URL; 'key' is what a page sets as $active to highlight itself.
const XTT_NAV = [
    ['key' => 'home',       'href' => '/',           'label' => 'Home'],
    ['key' => 'about',      'href' => 'about',       'label' => 'About'],
    ['key' => 'services',   'href' => 'services',    'label' => 'Services'],
    ['key' => 'bss',        'href' => 'bss',         'label' => 'BSS'],
    ['key' => 'gallery',    'href' => 'gallery',     'label' => 'Gallery'],
    ['key' => 'insights',   'href' => 'insights',    'label' => 'Insights'],
    ['key' => 'leadership', 'href' => 'leadership',  'label' => 'Leadership'],
    ['key' => 'contact',    'href' => 'contact',     'label' => 'Contact'],
];

// Footer "Services" column.
const XTT_SERVICES = [
    ['href' => 'audit',    'label' => 'Audit &amp; Assurance'],
    ['href' => 'tax',      'label' => 'Taxation &amp; Compliance'],
    ['href' => 'advisory', 'label' => 'Business Advisory &amp; Consulting'],
    ['href' => 'people',   'label' => 'People &amp; Human Capital'],
];

const XTT_SITE_URL   = 'https://xtrathinktank.com';
const XTT_SITE_NAME  = 'XtraThinkTank Solutions Limited';
const XTT_PHONE_TEL  = '+2348145803637';
const XTT_PHONE_TEXT = '+234 814 580 3637';
const XTT_EMAIL      = 'xtrathinktanksolutionsltd@gmail.com';

/** HTML-escape for attribute values. Titles/labels above are already HTML. */
function xtt_attr(string $s): string
{
    return htmlspecialchars(html_entity_decode($s, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
}
