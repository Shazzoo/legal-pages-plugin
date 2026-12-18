<?php

namespace Shazzoo\LegalPages\Filament\Resources;

use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use FinnWiel\ShazzooMedia\Components\Forms\ShazzooMediaPicker;
use Illuminate\Validation\Rules\Unique;
use Shazzoo\ContentStudioCore\Filament\Forms\LocaleFields;
use Shazzoo\LegalPages\Filament\Resources\LegalDocumentResource\Pages;
use Shazzoo\LegalPages\Models\LegalDocument;

final class LegalDocumentResource extends Resource
{
    protected static ?string $model = LegalDocument::class;

    protected static ?string $modelLabel = 'juridisch document';

    protected static ?string $pluralModelLabel = 'juridische documenten';

    protected static ?string $navigationLabel = 'Juridisch';

    protected static ?string $slug = 'legal-documents';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-scale';

    protected static ?int $navigationSort = 22;

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return 'Plugins';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->schema([
            LocaleFields::locale(),
            LocaleFields::translationOf(LegalDocument::class),
            TextInput::make('title')
                ->label('Titel')
                ->required()
                ->maxLength(255),
            TextInput::make('slug')
                ->label('Slug')
                ->prefix('/')
                ->required()
                ->alphaDash()
                ->maxLength(255)
                ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule->where('locale', $get('locale'))),
            DatePicker::make('last_updated_at')
                ->label('Laatst bijgewerkt')
                ->helperText('Staat boven de tekst op de pagina.'),
            Toggle::make('is_published')
                ->label('Gepubliceerd')
                ->helperText('Uit = de pagina geeft een 404.')
                ->inline(false),
            ShazzooMediaPicker::make('file_id')
                ->label('Pdf')
                ->acceptedFileTypes(['application/pdf'])
                ->helperText('Met een pdf gaat de pagina direct naar het bestand en wordt de tekst hieronder niet getoond. Een nieuwe versie: kies hier de nieuwe pdf.')
                ->columnSpanFull(),
            RichEditor::make('body')
                ->label('Tekst')
                ->columnSpanFull(),
            Section::make('SEO')
                ->columns(2)
                ->collapsed()
                ->columnSpanFull()
                ->schema([
                    TextInput::make('seo_title')
                        ->label('SEO-titel')
                        ->placeholder('Standaard de titel')
                        ->maxLength(255),
                    Textarea::make('seo_description')
                        ->label('SEO-omschrijving')
                        ->rows(2),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filtersTriggerAction(fn (Action $action): Action => $action->tooltip($action->getLabel()))
            ->reorderRecordsTriggerAction(fn (Action $action, Table $table, bool $isReordering): Action => $action
                ->label($isReordering ? __('Klaar') : $action->getLabel())
                ->tooltip($isReordering ? __('Klaar') : $action->getLabel())
                ->extraAttributes($table->isFilterable() ? ['style' => 'display: none'] : []))
            ->columns([
                TextColumn::make('title')->label('Titel')->searchable(),
                LocaleFields::column(),
                TextColumn::make('slug')->label('URL')->prefix('/'),
                TextColumn::make('last_updated_at')->label('Laatst bijgewerkt')->date(),
                IconColumn::make('is_published')->label('Gepubliceerd')->boolean(),
            ])
            ->filters([
                LocaleFields::filter(),
            ])
            ->actions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLegalDocuments::route('/'),
            'create' => Pages\CreateLegalDocument::route('/create'),
            'edit' => Pages\EditLegalDocument::route('/{record}/edit'),
        ];
    }
}
