<?php

use Livewire\Component;

new class extends Component
{
    public $myName = "Fatima";
    public $date;
    public $gretting = "";
   
    public function getValue($value){
    $this->myName = $value;
    }
    public function mount()
    {
        date_default_timezone_set('Asia/Kabul');
        $this->date = date('H');

        if ($this->date >= 18) {
            $this->gretting = "Good Evening";
        } elseif ($this->date >= 12) {
            $this->gretting = "Good Afternoon";
        } else {
            $this->gretting = "Good Morning";
        }
    }
};
?>
<!-- fee of course -->
<div class="w-full p-5 flex justify-between max-w-6xl bg-gray-700 rounded-b-xl backdrop:blur-3xl">
    <h1 class="text-green-400 text-3xl font-bold ">Hi there {{$myName}} {{$gretting}}</h1>
    <input type="text" placeholder="Enter your name" wire:input="getValue($event.target.value)" class=" ring-2 py-1 focus:outline-0 border-white rounded-md text-gray-300">
</div>