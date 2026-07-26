<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;

/**
 * @property-read Schema $form
 */
class SiteSettings extends Page
{
    use InteractsWithFormActions;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $navigationLabel = 'Logo & Branding';

    protected static ?string $title = 'Logo & Branding';

    protected static ?int $navigationSort = -1;

    protected static ?string $slug = 'site-settings';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SiteSetting::current()->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                FileUpload::make('logo')
                    ->label('Logo Image')
                    ->image()
                    ->disk('public')
                    ->directory('branding')
                    ->imageEditor()
                    ->maxSize(2048)
                    ->columnSpanFull()
                    ->helperText('Shown in the website header. Transparent PNG or SVG works best (e.g. 320×80). Leave empty to fall back to the default BSFGroup logo.'),
            ]);
    }

    public function save(): void
    {
        $setting = SiteSetting::current();
        $previousLogo = $setting->logo;

        $setting->fill($this->form->getState())->save();

        if (filled($previousLogo) && $previousLogo !== $setting->logo) {
            Storage::disk('public')->delete($previousLogo);
        }

        Notification::make()
            ->success()
            ->title('Branding updated')
            ->send();
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make($this->getFormActions())
                    ->key('form-actions'),
            ]);
    }

    /**
     * @return array<Action | ActionGroup>
     */
    public function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save changes')
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }
}
