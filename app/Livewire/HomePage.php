<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Jeniskerajinan;
use App\Models\Category;
use Livewire\Attributes\Title;

#[Title('Home Page - PranaCraft')]
class HomePage extends Component
{
    public function render()
    {
        $jeniskerajinans = Jeniskerajinan::where('is_active', 1)->get();
        $categories = Category::where('is_active', 1)->get();
        return view('livewire.home-page', [
            'jeniskerajinans' => $jeniskerajinans,
            'categories' => $categories,
        ]);
    }
}
