<div>
    <form wire:submit.prevent="upload">
        <input type="file" wire:model="files" multiple>
        @error('files.*') <span class="error">{{ $message }}</span> @enderror
        <button type="submit">Upload</button>
    </form>

    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif
</div>