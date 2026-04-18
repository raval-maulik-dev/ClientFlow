<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSettingsRequest;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use Illuminate\Http\Request;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function show(): View
    {
        $tenant = auth()->user()->tenant;
        $catalogUrl = route('catalog.show', $tenant->slug);
        $catalogQrCode = $this->generateQrSvg($catalogUrl);

        return view('settings.show', compact('tenant', 'catalogUrl', 'catalogQrCode'));
    }

    public function updateCatalog(Request $request): RedirectResponse
    {
        auth()->user()->tenant->update([
            'catalog_show_prices' => $request->boolean('catalog_show_prices'),
        ]);

        return redirect()->route('settings.show')->with('success', 'Catalog settings saved.');
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        auth()->user()->tenant->update($request->validated());

        return redirect()->route('settings.show')->with('success', 'Settings saved.');
    }

    private function generateQrSvg(string $url): string
    {
        $renderer = new ImageRenderer(new RendererStyle(200), new SvgImageBackEnd());
        $svg = (new Writer($renderer))->writeString($url);

        // Replace fixed pixel dimensions with a viewBox so the SVG scales to its container
        return (string) preg_replace(
            '/<svg([^>]*)\s+width="(\d+)"\s+height="(\d+)"/',
            '<svg$1 viewBox="0 0 $2 $3" width="100%" height="100%"',
            $svg,
        );
    }
}
