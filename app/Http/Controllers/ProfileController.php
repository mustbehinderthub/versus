<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use App\Models\UserImage;
use App\Services\ImageUploadService;
use App\Services\LeaderboardService;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function __construct(
        protected LeaderboardService $leaderboardService,
        protected ImageUploadService $imageUploadService,
    ) {}

    public function show(User $user): Response
    {
        return Inertia::render('Profile/Show', [
            'profileUser' => $user->load(['images', 'categoryEntries.category']),
            'rank' => $this->leaderboardService->getUserRank($user->id),
        ]);
    }

    public function edit(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $user instanceof MustVerifyEmail,
            'status' => session('status'),
            'images' => $user->images,
            'entries' => $user->categoryEntries()->with('category')->get(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => 'nullable|string|max:30|unique:users,username,' . $request->user()->id,
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $user = $request->user();

        $user->username = $request->input('username');
        $user->bio = $request->input('bio');

        if ($request->hasFile('avatar')) {
            $user->avatar_url = $this->imageUploadService->uploadAvatar($request->file('avatar'), $user);
        }

        $user->save();

        return back()->with('success', 'Profile updated.');
    }

    public function uploadImage(Request $request): RedirectResponse
    {
        $request->validate([
            'image' => 'required|image|max:5120',
        ]);

        $user = $request->user();

        if ($user->images()->count() >= 5) {
            return back()->withErrors(['image' => 'You can have a maximum of 5 images.']);
        }

        $result = $this->imageUploadService->uploadImage($request->file('image'));
        $maxSort = $user->images()->max('sort_order') ?? -1;

        $user->images()->create([
            'image_url' => $result['url'],
            'storage_path' => $result['path'],
            'sort_order' => $maxSort + 1,
        ]);

        return back()->with('success', 'Image uploaded.');
    }

    public function deleteImage(UserImage $image): RedirectResponse
    {
        if ($image->user_id !== auth()->id()) {
            abort(403);
        }

        if ($image->storage_path) {
            $this->imageUploadService->delete($image->storage_path);
        }

        $image->delete();

        return back()->with('success', 'Image deleted.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
