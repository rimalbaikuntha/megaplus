<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Inline SVG icons. Inlining avoids an extra request and lets icons inherit
 * colour, which matters on the dark panels.
 */
final class Icon
{
    private const PATHS = [
        /* navigation & ui */
        'arrow-right'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'arrow-left'   => '<path d="M19 12H5M11 18l-6-6 6-6"/>',
        'arrow-up'     => '<path d="M12 19V5M5 12l7-7 7 7"/>',
        'chevron-down' => '<path d="M6 9l6 6 6-6"/>',
        'chevron-up'   => '<path d="M18 15l-6-6-6 6"/>',
        'chevron-right'=> '<path d="M9 18l6-6-6-6"/>',
        'chevron-left' => '<path d="M15 18l-6-6 6-6"/>',
        'close'        => '<path d="M18 6L6 18M6 6l12 12"/>',
        'plus'         => '<path d="M12 5v14M5 12h14"/>',
        'minus'        => '<path d="M5 12h14"/>',
        'check'        => '<path d="M20 6L9 17l-5-5"/>',
        'search'       => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>',
        'menu'         => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'filter'       => '<path d="M4 6h16M7 12h10M10 18h4"/>',
        'sliders'      => '<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/>',
        'check-circle' => '<circle cx="12" cy="12" r="10"/><path d="M8 12.5l2.6 2.6L16 9.7"/>',
        'x-circle'     => '<circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6M9 9l6 6"/>',
        'printer'      => '<path d="M6 9V3h12v6M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><path d="M6 14h12v7H6z"/>',
        'scale'        => '<path d="M12 3v18M7 21h10M3 8l4-4 4 4M3 8a4 4 0 008 0M13 8l4-4 4 4M13 8a4 4 0 008 0M6 4h12"/>',
        'clipboard'    => '<rect x="8" y="3" width="8" height="4" rx="1"/><path d="M16 5h2a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h2"/>',
        'help'         => '<circle cx="12" cy="12" r="10"/><path d="M9.2 9a3 3 0 015.6 1.5c0 2-3 2.5-3 4M12 17h.01"/>',
        'bell'         => '<path d="M18 8a6 6 0 10-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 01-3.4 0"/>',
        'anchor-point' => '<circle cx="12" cy="12" r="3"/><path d="M12 2v7M12 15v7M2 12h7M15 12h7"/>',
        'external'     => '<path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6M15 3h6v6M10 14L21 3"/>',
        'download'     => '<path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/>',
        'share'        => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5l6.8 4M15.4 6.5l-6.8 4"/>',
        'info'         => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>',
        'alert'        => '<path d="M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L14.7 3.9a2 2 0 00-3.4 0z"/><path d="M12 9v4M12 17h.01"/>',
        'heart'        => '<path d="M20.8 4.6a5.5 5.5 0 00-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 00-7.8 7.8l1.1 1L12 21l7.7-7.6 1.1-1a5.5 5.5 0 000-7.8z"/>',
        'star'         => '<path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.9L12 17.8 5.8 21l1.2-6.9-5-4.9 6.9-1z"/>',
        'eye'          => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
        'edit'         => '<path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 013 3L12 15l-4 1 1-4z"/>',
        'trash'        => '<path d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>',
        'refresh'      => '<path d="M23 4v6h-6M1 20v-6h6"/><path d="M3.5 9a9 9 0 0114.9-3.4L23 10M1 14l4.6 4.4A9 9 0 0020.5 15"/>',

        /* travel */
        'plane'        => '<path d="M17.8 19.2L16 11l3.5-3.5a2.1 2.1 0 00-3-3L13 8 4.8 6.2a.8.8 0 00-.8 1.3L8 11l-2 3H3.5a.6.6 0 00-.4 1l2.6 2.3L8 20a.6.6 0 001-.4V17l3-2 3.5 3.9a.8.8 0 001.3-.7z"/>',
        'plane-takeoff'=> '<path d="M2 22h20M3.8 14.6l2.6.7 3.2-3.2-6-3.4 1.6-1.6 7.9 1.4 3.4-3.4a2 2 0 112.8 2.8l-3.4 3.4 1.4 7.9-1.6 1.6-3.4-6-3.2 3.2.7 2.6-1.3 1.3-2-3.6-3.6-2z"/>',
        'bed'          => '<path d="M2 20v-8a2 2 0 012-2h16a2 2 0 012 2v8M2 16h20M6 10V7a1 1 0 011-1h4a1 1 0 011 1v3"/>',
        'building'     => '<path d="M3 21h18M5 21V5a2 2 0 012-2h10a2 2 0 012 2v16M9 7h2M13 7h2M9 11h2M13 11h2M9 15h2M13 15h2"/>',
        'map-pin'      => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/>',
        'map'          => '<path d="M1 6v16l7-4 8 4 7-4V2l-7 4-8-4-7 4z"/><path d="M8 2v16M16 6v16"/>',
        'globe'        => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>',
        'compass'      => '<circle cx="12" cy="12" r="10"/><path d="M16.2 7.8l-2.1 6.3-6.3 2.1 2.1-6.3z"/>',
        'mountain'     => '<path d="M2 20h20L14.5 6l-3.2 5.8L9 9z"/><path d="M11.3 11.8L9 9l-7 11"/>',
        'calendar'     => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'clock'        => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'users'        => '<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.9M16 3.1a4 4 0 010 7.8"/>',
        'user'         => '<path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'briefcase'    => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/>',
        'wallet'       => '<path d="M21 12V7H5a2 2 0 010-4h14v4"/><path d="M3 5v14a2 2 0 002 2h16v-5"/><path d="M18 12a2 2 0 000 4h4v-4z"/>',
        'diamond'      => '<path d="M6 3h12l4 6-10 12L2 9z"/><path d="M2 9h20M12 3L8 9l4 12 4-12-4-6z"/>',
        'paw'          => '<circle cx="11" cy="4" r="2"/><circle cx="18" cy="8" r="2"/><circle cx="4" cy="8" r="2"/><path d="M11 10c-2.8 0-5 2.2-5 5 0 2 1.2 3 2.6 3 .9 0 1.6-.4 2.4-.4s1.5.4 2.4.4c1.4 0 2.6-1 2.6-3 0-2.8-2.2-5-5-5z"/>',
        'wave'         => '<path d="M2 8c2.5 0 2.5 2 5 2s2.5-2 5-2 2.5 2 5 2 2.5-2 5-2M2 14c2.5 0 2.5 2 5 2s2.5-2 5-2 2.5 2 5 2 2.5-2 5-2"/>',
        'temple'       => '<path d="M12 2l8 5H4z"/><path d="M5 7v10M9 7v10M15 7v10M19 7v10M3 17h18M2 21h20"/>',
        'lotus'        => '<path d="M12 21c-5 0-9-3.5-9-7 1.8 0 3.3.6 4.4 1.5M12 21c5 0 9-3.5 9-7-1.8 0-3.3.6-4.4 1.5"/><path d="M12 21c-2.8 0-5-3.1-5-7 0-3.4 2.2-6.8 5-9 2.8 2.2 5 5.6 5 9 0 3.9-2.2 7-5 7z"/>',
        'boot'         => '<path d="M6 3h4v8l6 3.5c1.6.9 2 1.9 2 3.5v3H4V5a2 2 0 012-2z"/><path d="M4 17h14"/>',
        'road'         => '<path d="M4 22L8 2M20 22L16 2M12 4v3M12 11v3M12 18v3"/>',
        'camera'       => '<path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/>',
        'passport'     => '<rect x="4" y="2" width="16" height="20" rx="2"/><circle cx="12" cy="10" r="3"/><path d="M9 17h6"/>',
        'shield'       => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'shield-check' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
        'file-text'    => '<path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/>',
        'sun'          => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        'sparkles'     => '<path d="M12 3l1.9 4.6L18.5 9.5 13.9 11.4 12 16l-1.9-4.6L5.5 9.5l4.6-1.9z"/><path d="M19 15l.8 1.9 1.9.8-1.9.8-.8 1.9-.8-1.9-1.9-.8 1.9-.8zM5 2l.6 1.4L7 4l-1.4.6L5 6l-.6-1.4L3 4l1.4-.6z"/>',
        'award'        => '<circle cx="12" cy="8" r="6"/><path d="M8.2 13.9L7 22l5-3 5 3-1.2-8.1"/>',
        'thumbs-up'    => '<path d="M7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3M14 9V5a3 3 0 00-3-3l-4 9v11h11.3a2 2 0 002-1.7l1.4-9A2 2 0 0021.7 9z"/>',
        'headset'      => '<path d="M3 18v-6a9 9 0 0118 0v6"/><path d="M21 19a2 2 0 01-2 2h-1a2 2 0 01-2-2v-3a2 2 0 012-2h3zM3 19a2 2 0 002 2h1a2 2 0 002-2v-3a2 2 0 00-2-2H3z"/>',
        'route'        => '<circle cx="6" cy="19" r="3"/><circle cx="18" cy="5" r="3"/><path d="M9 19h6a4 4 0 000-8H9a4 4 0 010-8h6"/>',
        'layers'       => '<path d="M12 2L2 7l10 5 10-5z"/><path d="M2 17l10 5 10-5M2 12l10 5 10-5"/>',
        'tag'          => '<path d="M20.6 13.4l-7.2 7.2a2 2 0 01-2.8 0l-8-8A2 2 0 012 11.2V4a2 2 0 012-2h7.2a2 2 0 011.4.6l8 8a2 2 0 010 2.8z"/><path d="M7 7h.01"/>',
        'gift'         => '<rect x="2" y="7" width="20" height="5" rx="1"/><path d="M12 22V7M4 12v8a2 2 0 002 2h12a2 2 0 002-2v-8"/><path d="M12 7H7.5a2.5 2.5 0 110-5C11 2 12 7 12 7zM12 7h4.5a2.5 2.5 0 100-5C13 2 12 7 12 7z"/>',
        'chart'        => '<path d="M3 3v18h18"/><path d="M7 14l4-4 4 3 5-6"/>',
        'inbox'        => '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.5 5.1L2 12v6a2 2 0 002 2h16a2 2 0 002-2v-6l-3.5-6.9A2 2 0 0016.8 4H7.2a2 2 0 00-1.7 1.1z"/>',
        'settings'     => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 00.3 1.8l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-1.8-.3 1.7 1.7 0 00-1 1.5V21a2 2 0 11-4 0v-.1A1.7 1.7 0 008 19.4a1.7 1.7 0 00-1.8.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1a1.7 1.7 0 00.3-1.8 1.7 1.7 0 00-1.5-1H2a2 2 0 110-4h.1A1.7 1.7 0 004.6 8a1.7 1.7 0 00-.3-1.8l-.1-.1a2 2 0 112.8-2.8l.1.1a1.7 1.7 0 001.8.3H9a1.7 1.7 0 001-1.5V2a2 2 0 114 0v.1a1.7 1.7 0 001 1.5 1.7 1.7 0 001.8-.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 00-.3 1.8V9a1.7 1.7 0 001.5 1H22a2 2 0 110 4h-.1a1.7 1.7 0 00-1.5 1z"/>',
        'logout'       => '<path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>',
        'lock'         => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>',
        'image'        => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>',
        'upload'       => '<path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12"/>',
        'grid'         => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'list'         => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
        'utensils'     => '<path d="M3 2v7a3 3 0 003 3v10M6 2v7M9 2v7M17 2c-1.7 0-3 2.7-3 6 0 2.5.8 4 2 4v10"/>',
        'coffee'       => '<path d="M18 8h1a4 4 0 010 8h-1"/><path d="M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4z"/><path d="M6 1v3M10 1v3M14 1v3"/>',
        'languages'    => '<path d="M5 8h14M9 5v3M11.5 19c2-4 3.5-7.5 4.5-11M13 15h8"/><path d="M4 19l5-11 5 11"/>',
        'currency'     => '<circle cx="12" cy="12" r="10"/><path d="M15 9.5a3 3 0 00-3-1.5c-1.7 0-3 1-3 2.2 0 2.8 6 1.4 6 4.1 0 1.3-1.3 2.2-3 2.2a3 3 0 01-3-1.5M12 6v12"/>',

        /* contact */
        'phone'        => '<path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012.1 4.2 2 2 0 014.1 2h3a2 2 0 012 1.7c.1 1 .4 1.9.7 2.8a2 2 0 01-.5 2.1L8.1 9.9a16 16 0 006 6l1.3-1.3a2 2 0 012.1-.4c.9.3 1.8.6 2.8.7a2 2 0 011.7 2z"/>',
        'mail'         => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 6L2 7"/>',
        'whatsapp'     => '<path d="M12.04 2a9.9 9.9 0 00-8.5 15l-1.3 4.8 4.9-1.3A9.9 9.9 0 1012.04 2z"/><path d="M8.6 7.4c.2-.4.4-.4.6-.4h.5c.2 0 .4 0 .6.5l.8 1.8c.1.2 0 .4-.1.6l-.4.5c-.1.2-.3.3-.1.6a7.4 7.4 0 003.4 3c.3.1.5 0 .6-.1l.6-.7c.2-.2.4-.2.6-.1l1.7.8c.2.1.4.2.4.4v.5c0 .3-.3.9-.5 1.1-.3.3-1 .6-1.7.6-1.3 0-3.2-.8-4.8-2.3-1.8-1.7-2.7-3.6-2.7-4.9 0-.8.3-1.5.5-1.9z"/>',
        'facebook'     => '<path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>',
        'instagram'    => '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
        'youtube'      => '<path d="M22.5 7a2.8 2.8 0 00-2-2C18.8 4.5 12 4.5 12 4.5s-6.8 0-8.5.5a2.8 2.8 0 00-2 2A29 29 0 001 12a29 29 0 00.5 5a2.8 2.8 0 002 2c1.7.5 8.5.5 8.5.5s6.8 0 8.5-.5a2.8 2.8 0 002-2 29 29 0 00.5-5 29 29 0 00-.5-5z"/><path d="M10 15.5l5-3.5-5-3.5z"/>',
        'linkedin'     => '<path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-4 0v7h-4v-13h4v1.5A6 6 0 0116 8z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>',
        'twitter'      => '<path d="M18.2 2H21l-6.6 7.5L22.2 22h-6.1l-4.8-6.3L5.8 22H3l7.1-8.1L2.2 2h6.3l4.3 5.7zM17 20.2h1.6L7.1 3.7H5.4z"/>',
        'tiktok'       => '<path d="M21 8.5a6.5 6.5 0 01-4.5-1.8V15a6 6 0 11-6-6c.3 0 .7 0 1 .1v3.1a3 3 0 101 2.3V2h3a4.5 4.5 0 004.5 4.5z"/>',
    ];

    /** Icons whose paths are already closed shapes and should be filled. */
    private const FILLED = ['whatsapp', 'facebook', 'tiktok', 'twitter', 'youtube', 'linkedin', 'plane', 'plane-takeoff', 'star', 'temple', 'mountain', 'paw', 'boot', 'lotus'];

    public static function render(string $name, string $class = '', array $attributes = []): string
    {
        $path = self::PATHS[$name] ?? null;
        if ($path === null) {
            return '';
        }

        $filled = in_array($name, self::FILLED, true);
        $attrs = '';
        foreach ($attributes as $key => $value) {
            $attrs .= ' ' . htmlspecialchars((string) $key, ENT_QUOTES) . '="' . htmlspecialchars((string) $value, ENT_QUOTES) . '"';
        }

        return sprintf(
            '<svg class="%s" viewBox="0 0 24 24" fill="%s" stroke="%s" stroke-width="%s" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"%s>%s</svg>',
            htmlspecialchars($class, ENT_QUOTES),
            $filled ? 'currentColor' : 'none',
            $filled ? 'none' : 'currentColor',
            $filled ? '0' : '1.9',
            $attrs,
            $path
        );
    }

    public static function exists(string $name): bool
    {
        return isset(self::PATHS[$name]);
    }

    /** Every icon name, for the admin icon picker. @return array<int, string> */
    public static function names(): array
    {
        $names = array_keys(self::PATHS);
        sort($names);
        return $names;
    }
}
