<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    //

    // Propiedad pública para almacenar el contador
    public int $count = 0;

    // Método para incrementar el contador
    public function increment(): void
    {
        $this->count++;
    }

    // Método para decrementar el contador
    public function decrement(): void
    {
        $this->count--;
    }

}; ?>

@section('title', 'Contador')

<div class="flex h-full w-full flex-1 flex-col gap-4">
    <h1>Contador</h1>
    <p>El contador está en: {{ $count }}</p>
    <flux:button wire:click="increment" variant="primary">Incrementar</flux:button>
    <flux:button wire:click="decrement" variant="danger">Decrementar</flux:button>
</div>