<?php

namespace Modules\Backend\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\HomeCms;
use Modules\Backend\Http\Requests\HomeCms\StoreRequest;

class HomeCmsController extends Controller
{
    public function edit()
    {
        $cms = HomeCms::current();

        return view('backend::cms.home.edit', compact('cms'));
    }

    public function update(StoreRequest $request, $id)
    {
        $homeCms = HomeCms::findOrFail(decrypt($id));
        $oldSlideImages = array_filter(array_column($homeCms->hero_slides ?? [], 'image'));

        $slides = $this->buildSlides($request, $homeCms, $oldSlideImages);

        $uploads = HomeCms::handleImageUploads(
            $request,
            HomeCms::fileFields(),
            $homeCms->fileDirectory(),
            $homeCms
        );

        $homeCms->update(array_merge(
            $request->safe()->except(array_merge(HomeCms::fileFields(), ['hero_slides', 'statistics'])),
            $uploads,
            [
                'hero_slides' => $slides,
                'statistics' => $this->buildStatistics($request),
            ]
        ));

        // Images of removed or replaced slides
        foreach (array_diff($oldSlideImages, array_column($slides, 'image')) as $path) {
            $homeCms->deleteFileIfExists($path);
        }

        return redirect()->back()->with('success', 'Home page CMS updated successfully');
    }

    /**
     * Slides in the submitted (on-screen) order. A slide keeps its stored image unless a new
     * one is uploaded; "existing_image" must be one of this CMS's own slide images.
     */
    private function buildSlides(StoreRequest $request, HomeCms $homeCms, array $oldSlideImages): array
    {
        $slides = [];

        foreach ((array) $request->input('hero_slides', []) as $key => $slide) {
            $image = in_array($slide['existing_image'] ?? null, $oldSlideImages, true) ? $slide['existing_image'] : null;

            if ($request->hasFile("hero_slides.$key.image")) {
                $image = $homeCms->uploadFile($request->file("hero_slides.$key.image"), $homeCms->fileDirectory().'/slides');
            }

            if (! $image) {
                continue;
            }

            $slides[] = [
                'image' => $image,
                'image_alt' => $slide['image_alt'] ?? null,
                'title' => $slide['title'] ?? null,
                'description' => $slide['description'] ?? null,
                'button_text' => $slide['button_text'] ?? null,
                'button_link' => $slide['button_link'] ?? null,
            ];
        }

        return $slides;
    }

    /**
     * Up to 3 statistics; fully empty rows are dropped.
     */
    private function buildStatistics(StoreRequest $request): array
    {
        return collect((array) $request->input('statistics', []))
            ->take(HomeCms::MAX_STATISTICS)
            ->map(fn ($item) => [
                'count' => trim((string) ($item['count'] ?? '')),
                'title' => trim((string) ($item['title'] ?? '')),
            ])
            ->filter(fn ($item) => $item['count'] !== '' || $item['title'] !== '')
            ->values()
            ->all();
    }
}
