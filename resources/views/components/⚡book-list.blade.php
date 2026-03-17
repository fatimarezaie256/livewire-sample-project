<?php

use Livewire\Component;

new class extends Component
{
    //
    public $myName = "Fatima";
};
?>

<div>
    {{-- Because you are alive, everything is possible. - Thich Nhat Hanh --}}
    <h1>Hi I am {{$myName}}</h1>
    <h1 class="text-4xl text-green-700">hello world</h1>
</div>