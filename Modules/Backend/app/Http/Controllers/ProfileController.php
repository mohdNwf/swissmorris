<?php

namespace Modules\Backend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Modules\Backend\Http\Requests\Profile\UpdateRequest;

class ProfileController extends Controller
{
    /**
     * Show the profile edit page
     */
    public function edit()
    {
        $user = auth()->user();

        return view('backend::profile.edit', compact('user'));
    }

    /**
     * Update the profile
     */
    public function update(UpdateRequest $request)
    {
        try {
            $user = User::findOrFail(auth()->id());

            $data = [
                'name' => $request->name,
                'email' => $request->email,
            ];

            // Update password if filled
            if ($request->filled('password')) {
                $data['password'] = $request->password;
            }

            // Handle image upload
            $uploads = User::handleImageUploads(
                $request,
                User::fileFields(),
                (new User)->fileDirectory(),
                $user
            );

            $user->update(array_merge($data, $uploads));

            return redirect()
                ->back()
                ->with('success', 'Profile updated successfully');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Something went wrong: '.$e->getMessage());
        }
    }
}
