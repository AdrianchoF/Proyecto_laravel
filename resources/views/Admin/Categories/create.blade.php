<x-layouts::app>
    <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
                Dashboard
            </flux:breadcrumbs.item>

            <flux:breadcrumbs.item :href="route('admin.categories.index')" wire:navigate>
                Categorias
            </flux:breadcrumbs.item>

            <flux:breadcrumbs.item>
                Crear Categoria
            </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="card">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div class="max-w-md">
                <flux:input
                    name="name"
                    label="Nombre de la categoria"
                    placeholder="Dijite el nombre de la categoria"
                    value="{{ old('name') }}"
                    required
                />
            </div>
            <flux:button type="submit" variant="primary" class="mt-4">
                Crear Categoria
            </flux:button>
        </form>
    </div>
</x-layouts::app>
