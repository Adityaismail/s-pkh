<?php

namespace App\Livewire\Pengguna;

use App\Enums\Role;
use App\Models\User;
use App\Services\PenggunaService;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Form extends Component
{
    #[Locked]
    public ?int $userId = null;

    public string $name = '';
    public string $email = '';
    public string $role = 'kasi_kesra';
    public string $nip = '';
    public string $password = '';
    public bool $is_active = true;

    public function mount(?User $user = null): void
    {
        if ($user?->exists) {
            $this->authorize('update', $user);
            $this->userId = $user->id;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->role = $user->role->value;
            $this->nip = $user->nip ?? '';
            $this->is_active = $user->is_active;
        } else {
            $this->authorize('create', User::class);
        }
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255',
                Rule::unique('users', 'email')->ignore($this->userId)],
            'role' => ['required', Rule::enum(Role::class)],
            'nip' => ['nullable', 'string', 'max:30'],
            'is_active' => ['boolean'],
            'password' => [$this->userId ? 'nullable' : 'required', 'string', 'min:10'],
        ];
    }

    public function save(): void
    {
        $user = $this->userId ? User::findOrFail($this->userId) : null;
        $user
            ? $this->authorize('update', $user)
            : $this->authorize('create', User::class);

        $data = $this->validate();
        $data['nip'] = $data['nip'] ?: null;

        app(PenggunaService::class)->simpan($user, $data);

        session()->flash('status', $user ? 'Pengguna diperbarui.' : 'Pengguna ditambahkan.');
        $this->redirectRoute('pengguna.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.pengguna.form', ['roles' => Role::cases()]);
    }
}