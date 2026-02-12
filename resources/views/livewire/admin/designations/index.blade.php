<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl">
            Designaciones
        </flux:heading>
        <flux:subheading size="lg" class="mb-6">
            Lista de Designaciones para <strong>{{ getCompany()->name }}</strong>
        </flux:subheading>
        <flux:separator />
    </div>

    <div class="mb-4 flex justify-between items-center gap-4">
        <div class="flex-1 max-w-md">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Buscar designación..."
                icon="magnifying-glass" />
        </div>

        <flux:button variant="primary" icon="plus" class="cursor-pointer" wire:navigate>
            Nueva Designación
        </flux:button>
    </div>

    <div class="flex flex-col">
        <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="py-2 inline-block min-w-full sm:px-6 lg:px-8">
                <div class="overflow-hidden shadow-md rounded-lg">
                    <table class="min-w-full table">

                        <thead class="bg-gray-50 font-medium dark:border-neutral-500 dark:bg-neutral-600">
                            <tr>
                                <th class="font-bold">#</th>
                                <th class="text-left">Nombre de la Designación</th>
                                <th class="text-center">Departamento</th>
                                <th class="text-center">N° de empleados</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($designations as $key => $designation)
                                <tr
                                    class="border-b dark:border-neutral-500 hover:bg-gray-50 dark:hover:bg-neutral-700 transition-colors">
                                    <td class="text-center font-bold">
                                        {{ $key + 1 }}
                                    </td>
                                    <td>
                                        {{ $designation->name }}
                                    </td>
                                    <td class="text-center">
                                        <flux:badge color="zinc" size="sm">
                                            {{ $designation->department->name }}
                                        </flux:badge>
                                    </td>
                                    <td class="text-center">
                                        <flux:badge color="zinc" size="sm">
                                            {{ $designation->employees->count() }}
                                        </flux:badge>
                                    </td>
                                    <td>
                                        <div class="flex justify-center items-center gap-2">
                                            <flux:button variant="ghost" icon="pencil" size="sm"
                                                class="cursor-pointer" wire:navigate />
                                            <flux:button variant="danger" icon="trash" size="sm"
                                                class="cursor-pointer" />
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-8">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <flux:icon.building-office-2 class="w-12 h-12 text-gray-400" />
                                            <p class="text-gray-500 dark:text-gray-400">
                                                No se encontraron designaciones
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="mt-3">
                    {{ $designations->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
