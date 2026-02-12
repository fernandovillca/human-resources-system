<div>
    <div class="relative mb-6 w-full">
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">
                    Departamentos
                </flux:heading>
                <flux:subheading size="lg" class="mb-6">
                    Editar departamento de <strong> {{ getCompany()->name }} </strong>
                </flux:subheading>
            </div>
            <flux:button variant="ghost" icon="arrow-left" href="{{ route('departments.index') }}" wire:navigate>
                Volver
            </flux:button>
        </div>
        <flux:separator />
    </div>

    <div class="max-w-3xl mx-auto">
        <form wire:submit="update" class="space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-6">
                    Información del Departamento
                </h3>

                <div class="space-y-6">
                    <div>
                        <flux:input label="Nombre del Departamento" placeholder="Ej: Recursos Humanos"
                            wire:model.blur="department.name" type="text" />
                        @error('department.name')
                            <flux:error>{{ $message }}</flux:error>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4">
                <flux:button variant="ghost" href="{{ route('departments.index') }}" wire:navigate>
                    Cancelar
                </flux:button>

                <flux:button variant="primary" type="submit" icon="check">
                    Actualizar Departamento
                </flux:button>
            </div>
        </form>
    </div>
</div>
