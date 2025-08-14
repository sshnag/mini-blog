<?php

namespace App\Http\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            return $this->addError('email', 'Invalid credentials.');
        }

        // Use Livewire's redirect method
        return $this->redirect(route('posts.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
