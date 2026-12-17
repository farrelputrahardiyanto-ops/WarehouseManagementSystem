<?php

use Livewire\Component;

new class extends Component
{
    public function render()
    {
        return $this->view()
        ->layout('layouts.app')
        ->title('Test');
    }
};
?>

<div>

<div class="p-6 space-y-6">
    <div class="">
        <flux:heading size="xl">Testing New Environtment</flux:heading>
        <flux:heading>Learn something new</flux:heading>
    </div>

    <flux:separator></flux:separator>

    <div class="space-y-3">
        <flux:heading size="lg">Buttons</flux:heading>

        <div class="flex flex-wrap gap-3">
            <flux:button variant="primary">Primary</flux:button>
            <flux:button variant="filled">Filled</flux:button>
            <flux:button variant="danger">Danger</flux:button>
        </div>
    </div>

    <div class="space-y-3">
        <flux:heading size="lg">Badges</flux:heading>

        <div class="flex flex-wrap gap-3">
            <flux:badge color="green">Barang Masuk</flux:badge>
            <flux:badge color="red">Barang Keluar</flux:badge>
            <flux:badge color="yellow">Stok Menipis</flux:badge>
            <flux:badge color="blue">Tersedia</flux:badge>
        </div>
    </div>
</div>
    {{-- An unexamined life is not worth living. - Socrates --}}
</div>