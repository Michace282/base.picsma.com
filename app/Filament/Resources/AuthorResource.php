<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AuthorResource\Pages;
use App\Models\Author;
use Filament\Resources\Resource;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;

class AuthorResource extends Resource
{
    protected static ?string $model = Author::class;

    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';


    protected static bool $shouldRegisterNavigation = true;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('photo')
                    ->label('Photo')
                    ->image()
                    ->nullable()
                    ->disk('public')
                    ->directory('authors/photos')
                    ->imageEditor(),
                Forms\Components\TextInput::make('birth_year')
                    ->label('Birth Year')
                    ->numeric()
                    ->nullable()
                    ->minValue(1000)
                    ->maxValue(date('Y')),
                Forms\Components\TextInput::make('death_year')
                    ->label('Death Year')
                    ->numeric()
                    ->nullable()
                    ->minValue(1000)
                    ->maxValue(date('Y'))
                    ->after('birth_year'),
                Forms\Components\Textarea::make('biography')
                    ->label('Biography')
                    ->nullable()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Photo')
                    ->square()
                    ->size(50),
                Tables\Columns\TextColumn::make('birth_year')
                    ->label('Birth Year')
                    ->sortable(),
                Tables\Columns\TextColumn::make('death_year')
                    ->label('Death Year')
                    ->sortable(),
            ])
            ->filters([
                // Add filters if needed, e.g.:
                // Tables\Filters\SelectFilter::make('birth_year')
                //     ->options(range(1800, date('Y')))
                //     ->label('Birth Year'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListAuthors::route('/'),
            'create' => Pages\CreateAuthor::route('/create'),
            'edit' => Pages\EditAuthor::route('/{record}/edit'),
        ];
    }
}