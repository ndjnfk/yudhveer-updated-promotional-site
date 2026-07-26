<?php

use App\Filament\Pages\SiteSettings;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('falls back to the default logo when nothing has been uploaded', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('BSFGroup')
        ->assertSee('PLAY. WIN. REPEAT.');
});

it('shows the uploaded logo instead of the icon lockup', function () {
    SiteSetting::create(['logo' => 'branding/logo.png']);

    $this->get('/')
        ->assertOk()
        ->assertSee('/storage/branding/logo.png')
        ->assertDontSee('bi-suit-spade-fill', false);
});

it('lets an admin upload a new logo from the settings page', function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create());

    Livewire::test(SiteSettings::class)
        ->fillForm([
            'logo' => UploadedFile::fake()->create('new-logo.png', 20, 'image/png'),
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $setting = SiteSetting::current();

    expect($setting->logo)->not->toBeNull();

    Storage::disk('public')->assertExists($setting->logo);
});
