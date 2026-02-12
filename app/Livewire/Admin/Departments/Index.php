<?php

namespace App\Livewire\Admin\Departments;

use App\Models\Department;
use Livewire\Component;
use Livewire\Features\SupportPagination\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $perPage = 5;
    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->dispatch('confirm-delete', id: $id);
    }

    public function delete($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();

        $this->dispatch('confirm-delete', id: $id);
        $this->dispatch('success-delete', "Departamento '{$department->name}' eliminado correctamente");
    }

    public function render()
    {
        $departments = Department::inCompany()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.admin.departments.index', [
            'departments' => $departments,
        ]);
    }
}
