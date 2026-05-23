<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Components;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use App\Jobs\ProcessPaintingJob;

class UploadPaintings extends Page implements HasForms
{
    use InteractsWithForms;
    use WithFileUploads;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static bool $shouldRegisterNavigation = true;

    protected static string $view = 'filament.pages.upload-paintings';

    public ?array $files = [];

    public function form(Form $form): Form
    {
        return $form
            ->schema([
               Components\FileUpload::make('files')
                    ->label('Paintings')
                    ->multiple()
                    ->acceptedFileTypes(['image/*'])
                    ->maxFiles(10)
                    ->required()
                    ->directory('paintings/uploads')
                    ->disk('public')
                    ->preserveFilenames()
                    ->statePath('files')
                    ->live() // Enable direct uploads
                    ->afterStateUpdated(function ($state) {
                        $this->upload($state);
                    }),
            ])
            ->livewire($this);
    }

    public function upload($files): void
    {
        foreach ($files as $file) {
            $path = $file->store('paintings/uploads', 'public');
            ProcessPaintingJob::dispatch($path);
        }

        $this->form->fill(['files' => []]);

        Notification::make()
            ->title('Success')
            ->body('Files uploaded successfully.')
            ->success()
            ->send();
    }
}