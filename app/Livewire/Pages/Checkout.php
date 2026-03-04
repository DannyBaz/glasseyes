<?php

namespace App\Livewire\Pages;

use Illuminate\View\View;
use Livewire\Component;

class Checkout extends Component
{
    public CheckoutForm $form;
    public function mount(): void 
    {

    }
    
    public function render(): View
    {
        return view('livewire.pages.checkout');
    }
}
