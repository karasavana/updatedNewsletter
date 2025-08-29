<?php

namespace App\Livewire;

use Livewire\Component;

class Newsletter extends Component
{
    public $name = '';
    public $email = '';

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email:rfc,dns|ends_with:@gmail.com,@yahoo.com',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function submit()
    {
        $this->validate();

        // Flashes a temporary success message to the session.
        session()->flash('success_message', 'You have successfully subscribed!');

        // Clears the form inputs after successful submission.
        $this->reset(['name', 'email']);
    }

    public function render()
    {
        return view('livewire.newsletter');
    }
}