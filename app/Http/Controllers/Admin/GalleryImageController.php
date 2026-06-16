<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryImageController extends Controller
{
    public function index(): View
    {
        return view('admin.gallery.index', ['images' => GalleryImage::orderBy('sort_order')->get()]);
    }

    public function create(): View
    {
        return view('admin.gallery.form', ['image' => new GalleryImage()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['image_path'] = ImageUploader::upload($request->file('image'), 'gallery');
        GalleryImage::create($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Imagem adicionada.');
    }

    public function edit(GalleryImage $gallery): View
    {
        return view('admin.gallery.form', ['image' => $gallery]);
    }

    public function update(Request $request, GalleryImage $gallery): RedirectResponse
    {
        $data = $this->validated($request, false);
        $data['is_active'] = $request->boolean('is_active');
        $data['image_path'] = ImageUploader::upload($request->file('image'), 'gallery', $gallery->image_path);
        $gallery->update($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Imagem atualizada.');
    }

    public function destroy(GalleryImage $gallery): RedirectResponse
    {
        $gallery->delete();

        return back()->with('success', 'Imagem removida.');
    }

    private function validated(Request $request, bool $imageRequired = true): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'max:2048'],
        ]);
    }
}
