<?php

namespace App\Livewire\Admin\Designations;

use App\Models\Designation;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $designations = Designation::inCompany()->paginate(5);
        return view('livewire.admin.designations.index', compact('designations'));
    }
}
