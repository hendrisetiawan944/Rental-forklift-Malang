<?php

namespace App\Support;

class ContentSanitizer
{
    /**
     * Bersihkan komentar HTML dan markup UI nyasar (seperti Angular/web copy-paste)
     * sambil mempertahankan format artikel HTML yang wajar.
     */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $cleaned = $html;

        // 1. Hapus semua komentar HTML (termasuk <!----> dan <!--bindings=...-->)
        $cleaned = (string) preg_replace('/<!--[\s\S]*?-->/', '', $cleaned);

        // 2. Unwrap tag khusus UI seperti <ng-star-inserted> / <ng-container> / <model-response>
        $cleaned = (string) preg_replace('/<\/?(?:ng-star-inserted|ng-container|ng-component|source-footnote)\b[^>]*>/i', '', $cleaned);

        // 3. Hapus atribut nyasar hasil salin dari tampilan web / Angular / AI UI
        $cleaned = (string) preg_replace(
            '/\s+(?:data-path-to-node|data-index-in-node|data-sourcepos|data-hveid|data-ved|jslog|jscontroller|jsaction|jsname|_ngcontent-[a-z0-9_-]+|_nghost-[a-z0-9_-]+|ng-reflect-[a-z0-9_-]+)(?:\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+))?/i',
            '',
            $cleaned
        );

        // 4. Hapus class Angular/UI nyasar (ng-star-inserted, ng-tns-*, mat-*, cdk-*)
        $cleaned = (string) preg_replace_callback(
            '/\s+class\s*=\s*(["\'])(.*?)\1/i',
            static function (array $matches): string {
                $classes = preg_split('/\s+/', trim($matches[2])) ?: [];
                $kept = array_values(array_filter($classes, static function (string $cls): bool {
                    if ($cls === '') {
                        return false;
                    }

                    return ! preg_match('/^(?:ng-star-inserted|ng-tns-|ng-trigger|ng-animating|mat-|cdk-|mdc-)/i', $cls);
                }));

                if ($kept === []) {
                    return '';
                }

                return ' class="' . implode(' ', $kept) . '"';
            },
            $cleaned
        );

        // 5. Unwrap <span> polos tanpa atribut tersisa (ulangi untuk span bersarang)
        for ($i = 0; $i < 4; $i++) {
            $next = (string) preg_replace('/<span\s*>([\s\S]*?)<\/span>/i', '$1', $cleaned);
            if ($next === $cleaned) {
                break;
            }
            $cleaned = $next;
        }

        // 6. Rapikan spasi kosong berlebih sebelum penutup tag pembuka (mis. <p > -> <p>)
        $cleaned = (string) preg_replace('/<([a-z0-9]+)\s+>/i', '<$1>', $cleaned);

        return trim($cleaned);
    }
}
