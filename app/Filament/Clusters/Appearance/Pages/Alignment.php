<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Appearance\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use LogicException;
use Modules\UI\Filament\Components\SafeImageUpload;
use Modules\User\Filament\Clusters\Appearance;
use Modules\Xot\Filament\Pages\XotBasePage;

/**
 * Pagina Alignment nel Cluster Appearance.
 *
 * ⚠️ IMPORTANTE: Estende XotBasePage (Standalone), MAI Filament\Pages\Page!
 *
 * @property Schema $form
 *
 * @see XotBasePage
 * @see Modules/User/docs/wiki/reference/raccolta-strumenti.md#class-page-not-found-a8395113ca
 */
class Alignment extends XotBasePage
{
    protected static ?string $cluster = Appearance::class;

    /**
     * RITIRATA (#1315 lotto B): il salvataggio non e' implementato e l'audit del
     * back office lo ha visto come errore interno al click su Salva. Finche' non
     * esiste una persistenza vera la pagina non si apre (403) e non compare nel
     * menu. L'identita' del gestore per i rispondenti sta in
     * `quaeris.config.respondent` (#1301). Cancellazione in story a parte, come
     * i duplicati ritirati del lotto A.
     */
    public static function canAccess(): bool
    {
        return false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    protected static ?int $navigationSort = 4;

    public function mount(): void
    {
        $this->fillForms();
    }

    // protected function getForms(): array
    // {
    //    return [
    //        'editLogoForm',
    //    ];
    // }

    public function getViewData(): array
    {
        return [
            'heading' => 'left',
            'container' => 'left',
        ];
    }

    /**
     * @see Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md
     */
    public function schema(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Forms\Components\Section::make('Profile Information')
                // ->description('Update your account\'s profile information and email address.')
                // ->schema([
                ColorPicker::make('background_color'),
                SafeImageUpload::make('background'),
                ColorPicker::make('overlay_color'),
                TextInput::make('overlay_opacity')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100),
                // ])->columns(2),
            ])
            ->columns(2)
            // ->model($this->getUser())
            ->statePath('data');
    }

    /**
     * Persistenza non ancora implementata: meglio un errore esplicito che un falso salvataggio.
     * Da completare salvando `$this->form->getState()` (vedi Pages\Password + SaveTenantConfigAction).
     */
    public function updateData(): void
    {
        throw new LogicException('Alignment::updateData() non implementato');
    }

    protected function fillForms(): void
    {
        $this->form->fill();

        // heading e container non sono campi del form ma li usa l'anteprima della vista (@entangle('data.heading')):
        // senza un valore iniziale Livewire segnala "property data.heading cannot be found".
        $this->data = [...$this->data, ...$this->getViewData()];
    }

    /**
     * @return array<Action>
     */
    protected function getUpdateFormActions(): array
    {
        return [
            Action::make('updateAction')->submit('editForm'),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->update($data);

        return $record;
    }
}
