<x-layouts::app>
    <flux:breadcrumbs class="mb-4">
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Dashboard
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="route('admin.categories.index')" wire:navigate>
            Categorias
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>
            Editar Categoria
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="card">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="max-w-md">
                <flux:input
                    name="name"
                    label="Nombre de la categoria"
                    placeholder="Dijite el nombre de la categoria"
                    value="{{ old('name', $category->name) }}"
                    required
                />
            </div>

            <div class="flex items-center gap-3 mt-4">
                <flux:button type="submit" variant="primary">
                    Guardar Cambios
                </flux:button>
                <a href="{{ route('admin.categories.index') }}" wire:navigate class="text-sm text-body hover:underline">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</x-layouts::app>
