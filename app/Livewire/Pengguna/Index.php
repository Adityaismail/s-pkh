<?php

namespace App\Livewire\Pengguna;

use App\Models\User;
use App\Services\PenggunaService;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Pengguna')]
class Index extends Component
{
    use WithPagination;

    #[Url]
    public string $cari = '';

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
    }

    public function updatingCari(): void
    {
        $this->resetPage();
    }

    public function toggleAktif(int $id): void
    {
        $user = User::findOrFail($id);
        $this->authorize('toggleActive', $user);

        try {
            app(PenggunaService::class)->setAktif($user, ! $user->is_active);
            session()->flash('status', 'Status pengguna diperbarui.');
        } catch (ValidationException $e) {
            session()->flash('error', collect($e->errors())->flatten()->first());
        }
    }

    public function render()
    {
        $users = User::query()
            ->when($this->cari, fn ($q) => $q->where(
                fn ($q) => $q->where('name', 'like', "%{$this->cari}%")
                    ->orWhere('email', 'like', "%{$this->cari}%")
            ))
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.pengguna.index', compact('users'));
    }
}