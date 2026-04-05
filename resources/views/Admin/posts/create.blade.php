<x-layouts::app>
    <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
                Dashboard
            </flux:breadcrumbs.item>

            <flux:breadcrumbs.item :href="route('admin.posts.index')" wire:navigate>
                Posts
            </flux:breadcrumbs.item>

            <flux:breadcrumbs.item>
                Crear Post
            </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="card">
        <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="max-w-md">
                <flux:input
                    name="title"
                    id="title"
                    label="Titulo del post"
                    placeholder="Dijite el titulo del post"
                    value="{{ old('title') }}"
                    required
                />
            </div>
            <div class="max-w-md">
                <flux:input
                    name="slug"
                    id="slug"
                    label="Slug del post"
                    placeholder="Dijite el slug del post"
                    value="{{ old('slug') }}"
                    required
                />
            </div>
            <div class="max-w-md">
                <flux:select name="category_id" label="Categoria del post" placeholder="Seleccione una categoria" required>
                    @foreach($categories as $category)
                        <flux:select.option value="{{ $category->id }}">{{ $category->name }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>
            <div class="max-w-md">
                <flux:input type="file" name="image" label="Imagen del post" accept="image/*" />
            </div>
            <flux:button type="submit" variant="primary" class="mt-4">
                Crear Post
            </flux:button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const titleInput = document.getElementById('title');
            const slugInput = document.getElementById('slug');

            if (titleInput && slugInput) {
                titleInput.addEventListener('input', function() {
                    const title = this.value;
                    const slug = title.toLowerCase()
                        .normalize('NFD')
                        .replace(/[\u0300-\u036f]/g, '') // Remove accents
                        .replace(/[^a-z0-9\s-]/g, '')   // Remove non-alphanumeric
                        .trim()
                        .replace(/\s+/g, '-')           // Replace spaces with hyphens
                        .replace(/-+/g, '-');           // Remove duplicate hyphens
                    
                    slugInput.value = slug;
                });
            }
        });
    </script>
</x-layouts::app>
