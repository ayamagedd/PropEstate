<?php

namespace App\Support;

/**
 * Resolves a user-supplied virtual-tour URL into either an embeddable
 * iframe `src` or a plain click-through link.
 *
 * Many tour hosts (Matterport on unverified domains, Bing image searches,
 * Wikimedia, etc.) refuse iframes via X-Frame-Options or CSP.  Trying to
 * iframe them anyway gives users a "This content is blocked" page.  So we
 * only emit an iframe for hosts we *know* allow embedding, and fall back
 * to a button for everything else.
 */
class VirtualTourEmbed
{
    /**
     * @return array{kind: string, src: ?string, url: string, label: string}
     *   kind: 'iframe' | 'link'
     *   src : iframe src, or null when kind === 'link'
     *   url : the original URL (always populated, used as the click-through)
     *   label: human-readable host label, e.g. "YouTube", "Matterport"
     */
    public static function resolve(?string $url): ?array
    {
        if (!$url) return null;
        $url = trim($url);
        if ($url === '') return null;

        // 360° equirectangular panorama image — rendered inline by Pannellum.
        // This is a *real* virtual tour: the user can pan / look around.
        if (preg_match('~\.(jpe?g|png|webp)(\?|$)~i', $url) || str_contains(strtolower($url), 'pannellum')) {
            return [
                'kind'  => 'pano',
                'src'   => $url,
                'url'   => $url,
                'label' => '360° Panorama',
            ];
        }

        // YouTube — youtu.be, youtube.com/watch, /embed, /shorts.
        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return [
                'kind'  => 'iframe',
                'src'   => 'https://www.youtube-nocookie.com/embed/' . $m[1],
                'url'   => $url,
                'label' => 'YouTube',
            ];
        }

        // Vimeo — vimeo.com/123456789
        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $m)) {
            return [
                'kind'  => 'iframe',
                'src'   => 'https://player.vimeo.com/video/' . $m[1],
                'url'   => $url,
                'label' => 'Vimeo',
            ];
        }

        // Matterport — only their /show/ player URLs are embeddable, and
        // only when the model owner has enabled embedding.  We use the
        // dedicated embed URL and hope; if the owner disabled it, the user
        // will still get a click-through to the original.
        if (preg_match('~matterport\.com/show/\?m=([A-Za-z0-9]+)~', $url, $m)) {
            return [
                'kind'  => 'iframe',
                'src'   => 'https://my.matterport.com/show/?m=' . $m[1] . '&play=1',
                'url'   => $url,
                'label' => 'Matterport',
            ];
        }

        // Kuula 360 — kuula.co/share/...
        if (preg_match('~kuula\.co/share/(?:collection/)?([A-Za-z0-9]+)~', $url, $m)) {
            return [
                'kind'  => 'iframe',
                'src'   => $url,
                'url'   => $url,
                'label' => 'Kuula 360',
            ];
        }

        // Anything else — never iframe; just give the user a button.
        $host = parse_url($url, PHP_URL_HOST) ?: 'external site';
        return [
            'kind'  => 'link',
            'src'   => null,
            'url'   => $url,
            'label' => $host,
        ];
    }
}
