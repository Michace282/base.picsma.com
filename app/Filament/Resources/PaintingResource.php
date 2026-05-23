<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaintingResource\Pages;
use App\Models\Painting;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;

class PaintingResource extends Resource
{
    public static ?string $model = Painting::class;

    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';

     public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title_en')->required(),
                Forms\Components\TextInput::make('title_de')->required(),
                Forms\Components\TextInput::make('title_ua')->required(),
                Forms\Components\Select::make('author_id')
                    ->relationship('author', 'name')
                    ->searchable()
                    ->required(),
                Forms\Components\TextInput::make('year')->numeric()->nullable(),
                Forms\Components\TextInput::make('style')->nullable(),
                Forms\Components\Select::make('tags')
                    ->relationship('tags', 'name', fn ($query) => $query->where('type', 'theme'))
                    ->multiple()
                    ->label('Theme')
                    ->searchable(),
                Forms\Components\Select::make('tags')
                    ->relationship('tags', 'name', fn ($query) => $query->where('type', 'mood'))
                    ->multiple()
                    ->label('Mood/Season')
                    ->searchable(),
                Forms\Components\Select::make('tags')
                    ->relationship('tags', 'name', fn ($query) => $query->where('type', 'placement'))
                    ->multiple()
                    ->label('Placement')
                    ->searchable(),
                Forms\Components\Textarea::make('description_en')->required(),
                Forms\Components\Textarea::make('description_de')->required(),
                Forms\Components\Textarea::make('description_ua')->required(),
                Forms\Components\TagsInput::make('facts_en')->nullable(),
                Forms\Components\TagsInput::make('facts_de')->nullable(),
                Forms\Components\TagsInput::make('facts_ua')->nullable(),
                Forms\Components\TagsInput::make('color_palette')->nullable(),
                Forms\Components\Select::make('orientation')
                    ->options([
                        'horizontal' => 'Horizontal',
                        'vertical' => 'Vertical',
                        'square' => 'Square',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('width_cm')->numeric()->nullable(),
                Forms\Components\TextInput::make('height_cm')->numeric()->nullable(),
                Forms\Components\TextInput::make('original_size_text')->nullable(),
                Forms\Components\TextInput::make('resolution')->required(),
                Forms\Components\Select::make('quality')
                    ->options([
                        'high' => 'High',
                        'low' => 'Low',
                    ])
                    ->required(),
                Forms\Components\Checkbox::make('white_label'),
                Forms\Components\Select::make('status')
                    ->options([
                        'published' => 'Published',
                        'draft' => 'Draft',
                    ])
                    ->required(),
                Forms\Components\FileUpload::make('file_path_original')->required(),
                Forms\Components\FileUpload::make('file_path_preview')->required(),
                Forms\Components\Select::make('collections')
                    ->relationship('collections', 'title')
                    ->multiple()
                    ->searchable(),
                Forms\Components\TextInput::make('price_print_uah')->numeric()->nullable(),
                Forms\Components\TextInput::make('price_print_usd')->numeric()->nullable(),
                Forms\Components\TextInput::make('price_print_eur')->numeric()->nullable(),
                Forms\Components\TextInput::make('price_gallery_uah')->numeric()->nullable(),
                Forms\Components\TextInput::make('price_gallery_usd')->numeric()->nullable(),
                Forms\Components\TextInput::make('price_gallery_eur')->numeric()->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('file_path_original')->label('Image'),
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('author.name')->sortable(),
                Tables\Columns\TextColumn::make('title_en')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('tags.name')
                    ->label('Tags')
                    ->formatStateUsing(fn ($state, $record) => $record->tags->pluck('name')->join(', ')),
                Tables\Columns\TextColumn::make('status')->sortable(),
                Tables\Columns\TextColumn::make('width_cm')->label('Width (cm)'),
                Tables\Columns\TextColumn::make('height_cm')->label('Height (cm)'),
                Tables\Columns\TextColumn::make('price_print_uah')->label('Print Price (UAH)'),
                Tables\Columns\TextColumn::make('price_print_usd')->label('Print Price (USD)'),
                Tables\Columns\TextColumn::make('price_print_eur')->label('Print Price (EUR)'),
                Tables\Columns\TextColumn::make('price_gallery_uah')->label('Gallery Price (UAH)'),
                Tables\Columns\TextColumn::make('price_gallery_usd')->label('Gallery Price (USD)'),
                Tables\Columns\TextColumn::make('price_gallery_eur')->label('Gallery Price (EUR)'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'published' => 'Published',
                        'draft' => 'Draft',
                    ]),
                Tables\Filters\SelectFilter::make('quality')
                    ->options([
                        'high' => 'High',
                        'low' => 'Low',
                    ]),
                Tables\Filters\SelectFilter::make('white_label')
                    ->options([
                        '1' => 'Yes',
                        '0' => 'No',
                    ]),
                Tables\Filters\SelectFilter::make('tags')
                    ->relationship('tags', 'name')
                    ->multiple(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Create')
                    ->icon('heroicon-o-plus')
                    ->color('primary'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPaintings::route('/'),
            'create' => Pages\CreatePainting::route('/create'),
            'edit' => Pages\EditPainting::route('/{record}/edit'),
        ];
    }
}