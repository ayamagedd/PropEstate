<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $properties = Property::where('status', 'approved')
            ->select('slug', 'updated_at')
            ->orderBy('updated_at', 'desc')
            ->get();

        $content = '<?xml version="1.0" encoding="UTF-8"?>';
        $content .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        // Homepage
        $content .= '<url>';
        $content .= '<loc>' . url('/') . '</loc>';
        $content .= '<changefreq>daily</changefreq>';
        $content .= '<priority>1.0</priority>';
        $content .= '</url>';

        // Properties listing
        $content .= '<url>';
        $content .= '<loc>' . route('properties.index') . '</loc>';
        $content .= '<changefreq>daily</changefreq>';
        $content .= '<priority>0.9</priority>';
        $content .= '</url>';

        // Mortgage calculator
        $content .= '<url>';
        $content .= '<loc>' . route('mortgage.calculator') . '</loc>';
        $content .= '<changefreq>monthly</changefreq>';
        $content .= '<priority>0.7</priority>';
        $content .= '</url>';

        // Individual properties
        foreach ($properties as $property) {
            $content .= '<url>';
            $content .= '<loc>' . route('properties.show', $property->slug) . '</loc>';
            $content .= '<lastmod>' . $property->updated_at->toW3cString() . '</lastmod>';
            $content .= '<changefreq>weekly</changefreq>';
            $content .= '<priority>0.8</priority>';
            $content .= '</url>';
        }

        $content .= '</urlset>';

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }
}
