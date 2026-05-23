<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CountryPriceResource\Pages;
use App\Models\CountryPrice;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;

class CountryPriceResource extends Resource
{
    public static ?string $model = CountryPrice::class;

    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('country')->required(),
                Forms\Components\Select::make('currency')
                    ->options([
                        'UAH' => 'UAH',
                        'USD' => 'USD',
                        'EUR' => 'EUR',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('print_cost')->numeric()->required(),
                Forms\Components\TextInput::make('stretch_cost')->numeric()->required(),
                Forms\Components\TextInput::make('markup')->numeric()->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('country')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('currency'),
                Tables\Columns\TextColumn::make('print_cost'),
                Tables\Columns\TextColumn::make('stretch_cost'),
                Tables\Columns\TextColumn::make('markup'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])->headerActions([
        Tables\Actions\CreateAction::make()
            ->label('Create')
            ->icon('heroicon-o-plus')
            ->color('primary'),
    ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCountryPrices::route('/'),
            'create' => Pages\CreateCountryPrice::route('/create'),
            'edit' => Pages\EditCountryPrice::route('/{record}/edit'),
        ];
    }
}