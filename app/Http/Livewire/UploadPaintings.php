<?php
namespace App\Http\Livewire;
use Livewire\Component;
use App\Jobs\ProcessPaintingJob;
use Livewire\WithFileUploads;

class UploadPaintings extends Component
{
    use WithFileUploads;
    public $files = [];
    public function upload()
    {
        $this->validate([
            'files.*' => 'required|file|mimes:jpg,png|max:10240',
        ]);

        foreach ($this->files as $file) {
            ProcessPaintingJob::dispatch($file);
        }
        $this->reset('files');
        session()->flash('message', 'Files uploaded successfully.');
    }
    public function render()
    {
        return view('livewire.upload-paintings');
    }
}