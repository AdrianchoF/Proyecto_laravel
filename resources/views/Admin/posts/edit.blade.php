<x-layouts::app>
    <flux:breadcrumbs class="mb-4">
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Dashboard
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="route('admin.posts.index')" wire:navigate>
            Posts
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>
            Editar Post
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="card">
        <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="max-w-md">
                <flux:input
                    name="title"
                    id="title"
                    label="Titulo del post"
                    placeholder="Dijite el titulo del post"
                    value="{{ old('title', $post->title) }}"
                    required
                />
            </div>

            <div class="max-w-md">
                <flux:input
                    name="slug"
                    id="slug"
                    label="Slug del post"
                    placeholder="Dijite el slug del post"
                    value="{{ old('slug', $post->slug) }}"
                    required
                />
            </div>

            <div class="max-w-md">
                <flux:select name="category_id" label="Categoria del post" placeholder="Seleccione una categoria" required>
                    @foreach($categories as $category)
                        <flux:select.option value="{{ $category->id }}" :selected="$category->id == old('category_id', $post->category_id)">
                            {{ $category->name }}
                        </flux:select.option>
                    @endforeach
                </flux:select>
            </div>

            <div class="max-w-md">
                <flux:input type="file" name="image" label="Imagen del post" accept="image/*" />
                @if($post->image_path)
                    <div class="mt-2 text-sm text-gray-500">
                        <p>Imagen actual:</p>
                        <img src="{{ asset('storage/' . $post->image_path) }}" alt="Imagen actual" class="mt-1 w-32 h-32 object-cover rounded-base shadow-sm">
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-3 mt-4">
                <flux:button type="submit" variant="primary">
                    Guardar Cambios
                </flux:button>
                <a href="{{ route('admin.posts.index') }}" wire:navigate class="text-sm text-body hover:underline">
                    Cancelar
                </a>
            </div>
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
