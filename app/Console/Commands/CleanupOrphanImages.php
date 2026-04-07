<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Posts;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class CleanupOrphanImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:cleanup';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Elimina imágenes huérfanas (sin post relacionado)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $postsPath = 'posts';

        // Obtener todas las imágenes en la carpeta posts
        $allImages = Storage::disk('public')->files($postsPath);

        // Obtener todas las rutas de imagen en la BD
        $dbImages = Posts::whereNotNull('image_path')->pluck('image_path')->toArray();

        $orphanCount = 0;

        foreach ($allImages as $imagePath) {
            // Si la imagen no está en ningún post, eliminarla
            if (!in_array($imagePath, $dbImages)) {
                Storage::disk('public')->delete($imagePath);
                $this->info("Eliminado: $imagePath");
                $orphanCount++;
            }
        }

        if ($orphanCount === 0) {
            $this->info('No hay imágenes huérfanas para eliminar.');
        } else {
            $this->info("Se eliminaron $orphanCount imágenes huérfanas.");
        }
    }
}
