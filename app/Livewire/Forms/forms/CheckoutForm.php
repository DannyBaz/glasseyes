<?php

namespace App\Livewire\Forms\forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class CheckoutForm extends Form
{
    #[Validate('required|min:3')]
    public string $name = '';
    #[Validate('required|email')]
    public string $email = '';
    #[Validate('required|min:10')]
    public string $billing_address = '';



    #[Validate('required|min:2')]
    public $country;
    #[Validate('required|min:2')]
    public $address_line_1;
    #[Validate('required|min:2')]
    public $address_line_2;
    #[Validate('required|min:2')]
    public $city;
    #[Validate('required|min:2')]
    public $state;
    #[Validate('required|min:2')]
    public $zip;
    #[Validate('required|min:2')]
    public $address_name;
}
