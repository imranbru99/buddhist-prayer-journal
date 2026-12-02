<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MettaPageResource\Pages;
use App\Models\MettaPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MettaPageResource extends Resource
{
    protected static ?string $model = MettaPage::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationLabel = 'Journal';

    protected static ?string $modelLabel = 'Buddhist Prayer Journal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('page_title')->label('Page')->required()->maxLength(180),
                Forms\Components\DatePicker::make('offered_on')->label('Date'),
                Forms\Components\TextInput::make('included_who')->label('Included')->required()->maxLength(180),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\Toggle::make('private')->label('Private'),
                Forms\Components\Select::make('tradition')->label('Tradition')->options(['theravada' => 'Theravada', 'mahayana' => 'Mahayana', 'vajrayana' => 'Vajrayana'])->required(),
                Forms\Components\Textarea::make('words')->label('Words')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('page_title')->label('Page')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('offered_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('included_who')->label('Included')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('private')->label('Private')->boolean(),
                Tables\Columns\TextColumn::make('tradition')->label('Tradition')->badge()->searchable(),
                Tables\Columns\TextColumn::make('words')->label('Words')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
