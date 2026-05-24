<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

/**
 * Streams a remote panorama image through our own domain so that Pannellum
 * can read pixels onto a <canvas> without tripping CORS.  Most image hosts
 * don't send Access-Control-Allow-Origin, and there's nothing the client
 * can do about that — but if *we* fetch the bytes server-side and re-serve
 * them, the browser sees a same-origin response.
 *
 * Responses are cached in the app cache for an hour so repeated views don't
 * re-fetch the upstream image.  SSRF guard: only http(s), public hosts.
 */
class PanoramaProxyController extends Controller
{
    private const MAX_BYTES = 25 * 1024 * 1024; // 25 MB cap

    public function show(Request $request)
    {
        $url = (string) $request->query('url');
        if ($url === '' || !$this->isSafe($url)) {
            abort(400, 'Invalid or unsafe panorama URL.');
        }

        $hash = sha1($url);
        $disk = Storage::disk('local');
        $bodyPath = "panorama-cache/{$hash}.bin";
        $metaPath = "panorama-cache/{$hash}.mime";

        if (!$disk->exists($bodyPath)) {
            $res = Http::timeout(30)
                ->withHeaders(['User-Agent' => 'PropEstate Panorama Proxy'])
                ->get($url);
            if (!$res->successful()) {
                abort(502, 'Upstream panorama could not be fetched.');
            }
            $body = $res->body();
            if (strlen($body) > self::MAX_BYTES) {
                abort(413, 'Panorama too large.');
            }
            $disk->put($bodyPath, $body);
            $disk->put($metaPath, $res->header('Content-Type') ?: 'image/jpeg');
        }

        return response($disk->get($bodyPath))
            ->header('Content-Type', $disk->exists($metaPath) ? $disk->get($metaPath) : 'image/jpeg')
            ->header('Cache-Control', 'public, max-age=86400')
            ->header('Access-Control-Allow-Origin', '*');
    }

    private function isSafe(string $url): bool
    {
        $parts = parse_url($url);
        if (!$parts || !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)) {
            return false;
        }
        $host = strtolower($parts['host'] ?? '');
        if ($host === '') return false;
        // SSRF: reject loopback / link-local / private IPs by resolved address.
        $ip = filter_var($host, FILTER_VALIDATE_IP) ? $host : gethostbyname($host);
        if ($ip && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return false;
        }
        return true;
    }
}
