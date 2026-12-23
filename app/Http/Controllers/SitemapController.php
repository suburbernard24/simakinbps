<?php

namespace App\Http\Controllers;

use App\Models\KonsultasiQuestion;
use App\Models\Publikasi;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            ['loc' => url('/'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('publikasi'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('publikasi.tabel'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('konsultasi.index'), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => route('pengaduan'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('skm'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('antrian'), 'changefreq' => 'daily', 'priority' => '0.7'],
        ];

        $publikasis = Publikasi::where('is_active', true)->orderBy('urutan')->get();
        foreach ($publikasis as $pub) {
            $urls[] = [
                'loc'        => route('publikasi.tabel', $pub->slug),
                'lastmod'    => optional($pub->updated_at)->toAtomString(),
                'changefreq' => 'weekly',
                'priority'   => '0.8',
            ];
        }

        $questions = KonsultasiQuestion::where('is_visible', true)
            ->orderByDesc('updated_at')
            ->limit(200)
            ->get();
        foreach ($questions as $q) {
            $urls[] = [
                'loc'        => route('konsultasi.show', $q->id),
                'lastmod'    => optional($q->updated_at)->toAtomString(),
                'changefreq' => 'weekly',
                'priority'   => '0.7',
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $item) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($item['loc']) . "</loc>\n";
            if (!empty($item['lastmod'])) {
                $xml .= '    <lastmod>' . e($item['lastmod']) . "</lastmod>\n";
            }
            $xml .= '    <changefreq>' . e($item['changefreq']) . "</changefreq>\n";
            $xml .= '    <priority>' . e($item['priority']) . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }
}
