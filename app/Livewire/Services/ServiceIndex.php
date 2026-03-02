<?php
namespace App\Livewire\Services;

use Livewire\Component;
use App\Models\Service;

class ServiceIndex extends Component
{
    public bool $showDeleteModal = false;
    public ?int $deleteId = null;

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        Service::findOrFail($this->deleteId)->delete();
        $this->showDeleteModal = false;
        session()->flash('success', 'Service supprimé.');
    }

    public function render()
    {
        $services = Service::orderBy('categorie')->get();
        return view('livewire.services.index', compact('services'))
            ->layout('layouts.app');
    }
}