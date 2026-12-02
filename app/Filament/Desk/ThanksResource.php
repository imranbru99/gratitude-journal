<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ThanksResource\Pages;
use App\Models\Thanks;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ThanksResource extends Resource
{
    protected static ?string $model = Thanks::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationLabel = 'Thanks';

    protected static ?string $modelLabel = 'Gratitude Journal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\TextInput::make('one')->label('One')->required()->maxLength(180),
                Forms\Components\TextInput::make('two')->label('Two')->required()->maxLength(180),
                Forms\Components\TextInput::make('three')->label('Three')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('one')->label('One')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('two')->label('Two')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('three')->label('Three')->searchable()->sortable(),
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
