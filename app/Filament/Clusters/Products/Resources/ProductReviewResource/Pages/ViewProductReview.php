<?php

namespace App\Filament\Clusters\Products\Resources\ProductReviewResource\Pages;

use App\Filament\Clusters\Products\Resources\ProductReviewResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewProductReview extends ViewRecord
{
    protected static string $resource = ProductReviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
