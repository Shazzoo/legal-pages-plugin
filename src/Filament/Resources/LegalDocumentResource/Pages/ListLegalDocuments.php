<?php

namespace Shazzoo\LegalPages\Filament\Resources\LegalDocumentResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Shazzoo\LegalPages\Filament\Resources\LegalDocumentResource;

final class ListLegalDocuments extends ListRecords
{
    protected static string $resource = LegalDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
