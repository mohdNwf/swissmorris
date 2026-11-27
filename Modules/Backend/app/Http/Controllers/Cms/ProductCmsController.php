<?php

namespace Modules\Backend\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\ProductCms;
use Modules\Backend\Http\Requests\ProductCms\StoreRequest;

class ProductCmsController extends Controller
{
    public function edit()
    {
        $cms = ProductCms::current();

        return view('backend::cms.product.edit', compact('cms'));
    }

    public function update(StoreRequest $request, $id)
    {
        $productCms = ProductCms::findOrFail(decrypt($id));

        $uploads = ProductCms::handleImageUploads(
            $request,
            ProductCms::fileFields(),
            $productCms->fileDirectory(),
            $productCms
        );

        $productCms->update(array_merge(
            $request->safe()->except(ProductCms::fileFields()),
            $uploads
        ));

        return redirect()->back()->with('success', 'Product CMS updated successfully');
    }
}
