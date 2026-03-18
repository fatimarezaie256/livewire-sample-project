<?php

use App\Models\booksTable;
use Livewire\Component;

new class extends Component
{
    public $book;

    public function mount(){
        $this->book = booksTable::all();
    }
};
?>

<div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 p-6">

    @foreach ($book as $book)
    <div class="bg-white shadow-lg rounded-xl p-5 flex flex-col gap-4 hover:shadow-2xl transition duration-300">
        <div class="flex justify-center">
            <i class="fa-solid fa-book-open text-green-600 text-4xl"></i>
        </div>
        <h1 class="text-xl font-bold text-center text-gray-800">
            {{ $book->title }}
        </h1>
        <p class="text-gray-600 text-center">
             Author: <span class="font-semibold">{{ $book->author }}</span>
        </p>
        <div class="flex justify-between items-center mt-2">
            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                ⭐ Rating: {{ $book->rating }}
            </span>

            <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                 Delete
            </button>
        </div>

    </div>
    @endforeach

</div>