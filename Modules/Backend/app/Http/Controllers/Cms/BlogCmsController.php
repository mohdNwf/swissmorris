<?php

namespace Modules\Backend\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\BlogCms;
use Modules\Backend\Http\Requests\BlogCms\StoreRequest;

class BlogCmsController extends Controller
{
    /**
     * Show edit page
     */
    public function edit()
    {
        $cms = BlogCms::current();

        return view('backend::cms.blog.edit', compact('cms'));
    }

    /**
     * Update CMS data
     */
    public function update(StoreRequest $request, $id)
    {
        $blogCms = BlogCms::findOrFail(decrypt($id));

        $uploads = BlogCms::handleImageUploads(
            $request,
            BlogCms::fileFields(),
            $blogCms->fileDirectory(),
            $blogCms
        );

        $blogCms->update(array_merge($request->safe()->except(BlogCms::fileFields()), $uploads));

        return redirect()
            ->back()
            ->with('success', 'Blog CMS updated successfully');
    }
}
