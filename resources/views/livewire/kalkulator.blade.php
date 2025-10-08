{{-- <div> --}}
    {{-- Success is as dangerous as failure. --}}
{{-- </div> --}}

<div class="mb-4">
    <form wire:submit.prevent="addKalkulator">
        <div class="form-group">
            <label for="name">Nama produk</label>
            <input type="text" name="name" class="form-control" wire:model="name" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Add</button>
    </form>
</div>
