<?php

use App\Models\Slider;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('guest cannot access slider management', function () {
    $this->get(route('admin.slider.index'))
        ->assertRedirect(route('login'));
});

test('operator can view slider list', function () {
    $user = User::factory()->create();
    $slider = Slider::create([
        'label' => 'Test Slide',
        'title' => 'Test Title',
        'description' => 'Test Desc',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->get(route('admin.slider.index'))
        ->assertOk()
        ->assertSee('Test Slide')
        ->assertSee('Test Title');
});

test('operator can create slider', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $image = UploadedFile::fake()->image('slide.jpg');

    $response = $this->actingAs($user)
        ->post(route('admin.slider.store'), [
            'label' => 'New Slide',
            'title' => 'New Title',
            'description' => 'New Desc',
            'button_primary_label' => 'Btn 1',
            'button_primary_url' => '/path1',
            'button_secondary_label' => 'Btn 2',
            'button_secondary_url' => '/path2',
            'sort_order' => 5,
            'is_active' => 1,
            'image' => $image,
        ]);

    $response->assertRedirect(route('admin.slider.index'));
    $this->assertDatabaseHas('sliders', [
        'title' => 'New Title',
        'sort_order' => 5,
    ]);

    $slider = Slider::where('title', 'New Title')->first();
    expect($slider->primaryImage)->not->toBeNull();
    Storage::disk('public')->assertExists($slider->primaryImage->file_path);
});

test('operator can update slider', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $slider = Slider::create([
        'label' => 'Old Slide',
        'title' => 'Old Title',
        'description' => 'Old Desc',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $image = UploadedFile::fake()->image('new-slide.jpg');

    $response = $this->actingAs($user)
        ->put(route('admin.slider.update', $slider->id), [
            'label' => 'Updated Slide',
            'title' => 'Updated Title',
            'description' => 'Updated Desc',
            'sort_order' => 2,
            'is_active' => 0,
            'image' => $image,
        ]);

    $response->assertRedirect(route('admin.slider.index'));
    $this->assertDatabaseHas('sliders', [
        'id' => $slider->id,
        'title' => 'Updated Title',
        'is_active' => 0,
    ]);

    $slider->refresh();
    expect($slider->primaryImage)->not->toBeNull();
    Storage::disk('public')->assertExists($slider->primaryImage->file_path);
});

test('operator can delete slider', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $slider = Slider::create([
        'label' => 'Delete Slide',
        'title' => 'Delete Title',
        'description' => 'Delete Desc',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    // Attach image
    $slider->gallery()->create([
        'file_path' => 'sliders/delete.jpg',
        'is_primary' => true,
        'sort_order' => 0,
    ]);
    Storage::disk('public')->put('sliders/delete.jpg', 'fake contents');

    $response = $this->actingAs($user)
        ->delete(route('admin.slider.destroy', $slider->id));

    $response->assertRedirect(route('admin.slider.index'));
    $this->assertDatabaseMissing('sliders', [
        'id' => $slider->id,
    ]);
    Storage::disk('public')->assertMissing('sliders/delete.jpg');
});
