<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;


class Users extends Component
{
    use WithPagination;
    use WithFileUploads;
    #[Validate('required|min:3')]
    public $name   = '';

    #[Validate('required|email:dns:unique:users')]
    public $email = '';

    #[Validate('required|min:3')]
    public $password = '';

    #[Validate('image|mimes:jpeg,png,jpg|max:1000')]
    public $avatar;


    public function createUser()
    {
    $validated = $this->validate();

    if($this->avatar){
        $validated['avatar'] = $this->avatar->store('avatars', 'public');
    }

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'avatar' => $validated['avatar']
        ]);
        $this->reset();
        session()->flash('success', 'User created successfully');
    }
    public function render()
    {
        return view(
            'livewire.users',
            [
                'users' => User::latest()->paginate(6)
            ]
        );
    }
}
