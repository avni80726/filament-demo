<?php

namespace App\Filament\Clusters\Products\Resources\ProductResource\Pages;

use App\Filament\Clusters\Products\Resources\ProductResource;
use Filament\Actions;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Gate;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    // protected function getActions(): array
    // {
    //     return [
    //         Actions\DeleteAction::make(),
    //     ];
    // }


protected function getSaveFormAction(): Action
{
    return Action::make('save')
        ->label('Save')
        //->disabled(fn () => ! Gate::allows('update', $this->record))
        ->action('save');
}

}
