<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Password;

#[Title('Lupa Password')]
class ForgotPasswordPage extends Component{

    public $email;

    public function save(){
        $this->validate([
            'email' => 'required|email|exists:users,email|max:255'
        ]);

        $status = Password::sendResetLink(['email' => $this->email]);

        if($status === Password::RESET_LINK_SENT){
            session()->flash('success', 'Link reset Password telah di kirim ke alamat email mu!');
            $this->email = '';
        }
    }

    public function render(){
        return view('livewire.auth.forgot-password-page');
    }
}
