<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSliderRequest;
use App\Http\Requests\UpdateSliderRequest;
use App\Models\Slider;
use App\Services\ImageUploadService;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliders = Slider::latest('id')->paginate(10);

        return view('admin.slider.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.slider.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSliderRequest $request, ImageUploadService $uploadService)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['button_primary_url'] = $request->input('button_primary_url') ?: '/usaha';
        $data['button_secondary_url'] = $request->input('button_secondary_url') ?: '/kegiatan';

        $slider = Slider::create($data);

        if ($request->hasFile('image')) {
            $uploadService->uploadAndAttach($slider, $request->file('image'), true);
        }

        return redirect()->route('admin.slider.index')->with('status', 'Slide hero berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Slider $slider)
    {
        return view('admin.slider.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSliderRequest $request, Slider $slider, ImageUploadService $uploadService)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['button_primary_url'] = $request->input('button_primary_url') ?: '/usaha';
        $data['button_secondary_url'] = $request->input('button_secondary_url') ?: '/kegiatan';

        $slider->update($data);

        if ($request->hasFile('image')) {
            // Delete old primary image if exists
            if ($slider->primaryImage) {
                $uploadService->delete($slider->primaryImage);
            }
            $uploadService->uploadAndAttach($slider, $request->file('image'), true);
        }

        return redirect()->route('admin.slider.index')->with('status', 'Slide hero berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Slider $slider)
    {
        // Media files auto-deleted via HasGallery trait + MediaObserver
        $slider->deleteOrFail();

        return redirect()->route('admin.slider.index')->with('status', 'Slide hero berhasil dihapus.');
    }
}
