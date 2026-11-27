<?php

namespace Modules\Backend\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\CommonCms;
use Modules\Backend\Http\Requests\CommonCms\StoreRequest;

class CommonCmsController extends Controller
{
    public function edit()
    {
        $cms = CommonCms::current();

        return view('backend::cms.common.edit', compact('cms'));
    }

    public function update(StoreRequest $request, $id)
    {
        $commonCms = CommonCms::findOrFail(decrypt($id));

        $uploads = CommonCms::handleImageUploads(
            $request,
            CommonCms::fileFields(),
            $commonCms->fileDirectory(),
            $commonCms
        );

        $commonCms->update(array_merge(
            $request->safe()->except(CommonCms::fileFields()),
            $uploads
        ));

        return redirect()->back()->with('success', 'Common CMS updated successfully');
    }
}
