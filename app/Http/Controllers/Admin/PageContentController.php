<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageContent;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageContentController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', [
            'contents' => PageContent::orderBy('page')->orderBy('section')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', ['pageContent' => new PageContent()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['image_path'] = ImageUploader::upload($request->file('image'), 'pages');

        PageContent::create($data);

        return redirect()->route('admin.pages.index')->with('success', 'Conteúdo criado.');
    }

    public function edit(PageContent $pageContent): View
    {
        return view('admin.pages.form', compact('pageContent'));
    }

    public function update(Request $request, PageContent $pageContent): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['image_path'] = ImageUploader::upload($request->file('image'), 'pages', $pageContent->image_path);
        $pageContent->update($data);

        return redirect()->route('admin.pages.index')->with('success', 'Conteúdo atualizado.');
    }

    public function destroy(PageContent $pageContent): RedirectResponse
    {
        $pageContent->delete();

        return back()->with('success', 'Conteúdo removido.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'page' => ['required', 'string', 'max:80'],
            'section' => ['required', 'string', 'max:80'],
            'title' => ['nullable', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:240'],
            'body' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}
