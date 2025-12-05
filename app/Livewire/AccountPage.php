<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Attribute;
use Livewire\Attributes\Title;

#[Title('My Account - ArtHub')]
class AccountPage extends Component
{
    public $name;
    public $email;
    public $phone;
    public $message = '';
    public $isEditing = false;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
    }

    public function toggleEdit()
    {
        $this->isEditing = !$this->isEditing;
    }

    public function saveProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20',
        ]);

        $user = Auth::user();
        $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ]);

        $this->message = 'Profile updated successfully!';
        $this->isEditing = false;

        // Clear message after 3 seconds
        $this->dispatch('messageCleared');
    }

    public function render()
    {
        return view('livewire.account-page');
    }
}
