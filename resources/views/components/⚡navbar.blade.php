<?php

use Livewire\Component;

new class extends Component
{
    public $myName = "Fatima";
    public $date;
    public $gretting = "";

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

<div class="w-full p-5 flex justify-between">
    <h1 class="text-gray-300 text-3xl font-bold">Hi there,{{$myName}} {{$gretting}}</h1>
    <input type="text" class="border py-1 focus:outline-0 border-white rounded-md text-gray-300">
</div>