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
                <flux:input type="file" name="image" id="imageInput" label="Imagen del post" accept="image/*" />
                <div id="imagePreviewContainer" class="mt-2 text-sm text-gray-500" style="display: none;">
                    <p>Vista previa:</p>
                    <img id="imagePreview" alt="Vista previa" class="mt-1 w-32 h-32 object-cover rounded-base shadow-sm">
                </div>
            </div>
            <flux:button type="submit" variant="primary" class="mt-4">
                Crear Post
            </flux:button>
        </form>
    </div>

    <script>
        function initSlugGenerator() {
            const titleInput = document.getElementById('title');
            const slugInput = document.getElementById('slug');

            if (!titleInput || !slugInput) {
                return;
            }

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

        function initImagePreview() {
            const fileInputs = document.querySelectorAll('input[type=file][name=image]');
            fileInputs.forEach(function(input) {
                input.addEventListener('click', function() {
                    this.value = null;
                });
            });

            document.addEventListener('change', function(event) {
                const input = event.target;
                if (!input || input.tagName !== 'INPUT' || input.type !== 'file' || input.name !== 'image') {
                    return;
                }

                const container = input.closest('.max-w-md');
                const imagePreview = container?.querySelector('#imagePreview');
                const imagePreviewContainer = container?.querySelector('#imagePreviewContainer');
                if (!imagePreview) {
                    return;
                }

                const file = input.files[0];
                if (!file) {
                    if (imagePreviewContainer) {
                        imagePreviewContainer.style.display = 'none';
                    }
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    console.warn('Archivo no es imagen:', file.type);
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    if (imagePreviewContainer) {
                        imagePreviewContainer.style.display = 'block';
                    }
                    imagePreview.style.display = 'block';
                    console.log('Preview actualizado correctamente');
                };
                reader.onerror = function() {
                    console.error('Error al leer la imagen');
                };
                reader.readAsDataURL(file);
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            initSlugGenerator();
            initImagePreview();
        });
    </script>
</x-layouts::app>
