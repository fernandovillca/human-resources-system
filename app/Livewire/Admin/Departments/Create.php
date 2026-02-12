<?php

namespace App\Livewire\Admin\Departments;

use App\Models\Department;
use App\Traits\WithToast;
use Livewire\Component;

class Create extends Component
{
    use WithToast;

    public $department;

    protected function rules()
    {
        return [
            'department.name' => 'required|string|max:150',
        ];
    }

    protected $messages = [
        'department.name.required' => 'El nombre del departamento es obligatorio.',
        'department.name.max' => 'El nombre no debe exceder 150 caracteres.',
    ];

    public function mount()
    {
        $this->department = new Department();
    }

    public function save()
    {
        $this->validate();

        $this->department->company_id = session('company_id');
        $this->department->save();

        $this->toastSuccess('Departamento creado exitosamente.');
        return $this->redirect(route('departments.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.departments.create');
    }
}
