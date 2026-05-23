<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteResource\Pages;
use App\Models\Site;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;

class SiteResource extends Resource
{
    public static ?string $model = Site::class;

    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')->required(),
                Forms\Components\TextInput::make('url')->required()->url(),
                Forms\Components\TextInput::make('api_token')->required(),
                Forms\Components\TagsInput::make('allowed_authors')->nullable(),
                Forms\Components\TagsInput::make('allowed_styles')->nullable(),
                Forms\Components\Select::make('allowed_collections')
                    ->relationship('collections', 'title')
                    ->multiple()
                    ->nullable(),
                Forms\Components\TextInput::make('language')->required(),
                Forms\Components\TextInput::make('currency')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('url'),
                Tables\Columns\TextColumn::make('language'),
                Tables\Columns\TextColumn::make('currency'),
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
            'index' => Pages\ListSites::route('/'),
            'create' => Pages\CreateSite::route('/create'),
            'edit' => Pages\EditSite::route('/{record}/edit'),
        ];
    }
}