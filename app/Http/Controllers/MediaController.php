<?php

namespace App\Http\Controllers;

use App\Models\CarCaseStudy;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MediaController extends Controller
{
    public function caseStudy(Request $request, int $id): Response|RedirectResponse
    {
        $record = CarCaseStudy::select(['id', 'featured_image', 'updated_at'])->find($id);

        return $this->serveImage(
            $request,
            $record?->featured_image,
            '/images/fallback-car.svg',
            'cs:' . $id . ':' . ($record?->updated_at?->timestamp ?? 0)
        );
    }

    public function post(Request $request, int $id): Response|RedirectResponse
    {
        $record = Post::select(['id', 'featured_image', 'updated_at'])->find($id);

        return $this->serveImage(
            $request,
            $record?->featured_image,
            '/images/posts/malang-road.jpg',
            'post:' . $id . ':' . ($record?->updated_at?->timestamp ?? 0)
        );
    }

    protected function serveImage(Request $request, ?string $raw, string $fallback, string $etagSeed): Response|RedirectResponse
    {
        if (! $raw) {
            return redirect($fallback);
        }

        $trimmed = trim($raw);

        if (str_starts_with($trimmed, 'data:image/')) {
            $commaPos = strpos($trimmed, ',');
            if ($commaPos !== false) {
                $header = substr($trimmed, 5, $commaPos - 5); // e.g. "image/jpeg;base64"
                $semiPos = strpos($header, ';');
                $mime = $semiPos !== false ? substr($header, 0, $semiPos) : $header;
                $mime = strtolower(trim($mime));

                $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'];
                if (! in_array($mime, $allowedMimes, true)) {
                    $mime = 'image/jpeg';
                } elseif ($mime === 'image/jpg') {
                    $mime = 'image/jpeg';
                }

                $payload = substr($trimmed, $commaPos + 1);
                $binary = base64_decode($payload, true);

                if ($binary !== false && $binary !== '') {
                    $etag = '"' . md5($etagSeed . ':' . strlen($binary)) . '"';
                    $headers = [
                        'Content-Type' => $mime,
                        'Cache-Control' => 'public, max-age=86400, s-maxage=86400, stale-while-revalidate=604800',
                        'ETag' => $etag,
                    ];

                    if ($request->headers->get('If-None-Match') === $etag) {
                        return response('', 304, $headers);
                    }

                    return response($binary, 200, $headers);
                }
            }

            return redirect($fallback);
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return redirect()->away($trimmed);
        }

        $normalized = '/' . ltrim(str_replace('\\', '/', $trimmed), '/');

        return redirect($normalized);
    }
}
