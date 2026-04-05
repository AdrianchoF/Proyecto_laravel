<x-layouts::app>

    {{-- Notificación Flash --}}
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-[-10px]"
            x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="mb-4 flex items-center justify-between gap-3 rounded-base border border-green-200 bg-green-50 px-4 py-3 text-green-800 text-sm">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                {{ session('success') }}
            </div>
            <button @click="show = false" class="text-green-600 hover:text-green-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd" />
                </svg>
            </button>
        </div>
    @endif

    <div class="mb-6 flex justify-between items-center">
        <flux:breadcrumbs class="mb-4">
            <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
                Dashboard
            </flux:breadcrumbs.item>
            <flux:breadcrumbs.item>
                Posts
            </flux:breadcrumbs.item>
        </flux:breadcrumbs>

        <a href="{{ route('admin.posts.create') }}" class="btn btn-blue text-sm">Crear Post</a>
    </div>

    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
        <table class="w-full text-sm text-left rtl:text-right text-body">
            <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium">Id</th>
                    <th scope="col" class="px-6 py-3 font-medium">Titulo</th>
                    <th scope="col" class="px-6 py-3 font-medium">Slug</th>
                    <th scope="col" class="px-6 py-3 font-medium">Excerpt</th>
                    <th scope="col" class="px-6 py-3 font-medium">Contenido</th>
                    <th scope="col" class="px-6 py-3 font-medium">Imagen</th>
                    <th scope="col" class="px-6 py-3 font-medium">Usuario_id</th>
                    <th scope="col" class="px-6 py-3 font-medium">Categoria_id</th>
                    <th scope="col" class="px-6 py-3 font-medium">Estado</th>
                    <th scope="col" class="px-6 py-3 font-medium">Fecha Publicacion</th>
                    <th scope="col" class="px-6 py-3 font-medium">Opciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr class="border-b hover:bg-neutral-primary-soft">
                        <th scope="row" class="px-6 py-4 font-medium whitespace-nowrap">
                            {{ $post->id }}
                        </th>
                        <td class="px-6 py-4">
                            {{ $post->title }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $post->slug }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $post->excerpt }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $post->content }}
                        </td>
                        <td class="px-6 py-4">
                            @if($post->image_path)
                                <img src="{{ asset('storage/' . $post->image_path) }}" alt="{{ $post->title }}" class="w-16 h-16 object-cover rounded-base">
                            @else
                                <span class="text-gray-400">Sin imagen</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            {{ $post->user_id }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $post->category_id }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $post->is_published }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $post->published_at }}
                        </td>
                        <td class="px-6 py-4 flex items-center gap-4">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-blue-600 hover:underline"
                                wire:navigate>
                                Editar
                            </a>

                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST"
                                onsubmit="return confirm('¿Estás seguro de que deseas eliminar este post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">
            {{ $posts->links() }}
        </div>
</x-layouts::app>