<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    <flux:header class="border-b dark:border-gray-400  dark:bg-gray-800">
        <flux:sidebar class="toggle" class="lg:hidden" icon="bars-3" inset="right"></flux:sidebar>

        <flux:brand href="" logo="https://thumb.wikimedia.org/wikipedia/commons/thumb/d/d5/Rust_programming_language_black_logo.svg/250px-Rust_programming_language_black_logo.svg.png?utm_source=en.wikipedia.org&utm_campaign=parser&utm_content=thumbnail"
        class=""></flux:brand>


        <flux:navbar class="-mb-px max-lg:hidden">
            <flux:navbar.item icon="home" href="#">Home</flux:navbar>


        </flux:navbar>

        <flux:radio.group x-data x-model="$flux.appearance">
            <flux:radio value="light">Light</flux:radio>
            <flux:radio value="dark">Dark</flux:radio>
            <flux:radio value="system">System</flux:radio>
        </flux:radio>


    </flux:header>
    {{-- Always remember that you are absolutely unique. Just like everyone else. - Margaret Mead --}}
</div>