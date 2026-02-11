<?php

namespace App\Http\Controllers;

use App\Models\CategoryEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryEntryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image|max:5120',
            'caption' => 'nullable|string|max:500',
        ]);

        $user = $request->user();
        $categoryId = $request->input('category_id');

        $existing = CategoryEntry::where('user_id', $user->id)
            ->where('category_id', $categoryId)
            ->first();

        $path = $request->file('image')->store('category-entries', 'public');
        $imageUrl = Storage::disk('public')->url($path);

        if ($existing) {
            if ($existing->storage_path) {
                Storage::disk('public')->delete($existing->storage_path);
            }
            $existing->update([
                'image_url' => $imageUrl,
                'storage_path' => $path,
                'caption' => $request->input('caption'),
            ]);
        } else {
            CategoryEntry::create([
                'user_id' => $user->id,
                'category_id' => $categoryId,
                'image_url' => $imageUrl,
                'storage_path' => $path,
                'caption' => $request->input('caption'),
            ]);
        }

        return back()->with('success', 'Entry saved successfully.');
    }

    public function destroy(CategoryEntry $entry): RedirectResponse
    {
        if ($entry->user_id !== auth()->id()) {
            abort(403);
        }

        if ($entry->storage_path) {
            Storage::disk('public')->delete($entry->storage_path);
        }

        $entry->delete();

        return back()->with('success', 'Entry removed.');
    }
}
