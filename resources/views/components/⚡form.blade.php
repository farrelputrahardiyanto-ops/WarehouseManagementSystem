<?php

use Livewire\Component;

new class extends Component
{
    public function render()
    {
        return $this->view()
        ->layout('layouts.app')
        ->title('Form');
    }
};
?>

<div>

    <div class="max-w-7xl mx-auto my-6 space-y-5 bg-zinc-100  dark:bg-gray-800 p-3 rounded-xl">
        <flux:heading size="xl" class="font-semibold">Tambah Barang</flux:heading>

        <flux:field>
            <flux:label>Kode Barang (SKU)</flux:label>
            <flux:input placeholder="MSK-002"></flux:input>
        </flux:field>

        <flux:field>
            <flux:label>Nama Barang</flux:label>
            <flux:input placeholder="Kawat Las 0.3"></flux:input>
        </flux:field>

        <flux:field>
            <flux:label>Kategori</flux:label>
            <flux:select>
                <flux:select.option value="tidak habis pakai">Tidak Habis Pakai</flux:select>
                <flux:select.option value="habis pakai">Habis Pakai</flux:select>
            </flux:select>
        </flux:field>

        <flux:field>
            <flux:label>Jumlah Stok Awal</flux:label>
            <flux:input type="number" placeholder="0"></flux:input>
        </flux:field>

        <flux:field>
            <flux:label>Deskripsi(opsional)</flux:label>
            <flux:textarea placeholder="Keterangan..."></flux:textarea>
        </flux:field>

        <div class="w-full flex  justify-end space-x-2 p-3">
            <flux:button variant="ghost">Batal</flux:button>
            <flux:button variant="primary">Simpan</flux:button>
        </div>


    </div>
    {{-- Be present above all else. - Naval Ravikant --}}
</div>