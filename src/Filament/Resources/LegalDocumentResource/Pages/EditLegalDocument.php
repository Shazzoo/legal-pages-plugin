<?php

namespace Shazzoo\LegalPages\Filament\Resources\LegalDocumentResource\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Shazzoo\LegalPages\Filament\Resources\LegalDocumentResource;

final class EditLegalDocument extends EditRecord
{
    protected static string $resource = LegalDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
