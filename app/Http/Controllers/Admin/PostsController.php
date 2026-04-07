<?php

namespace App\Http\Controllers\Admin;

use App\Models\Posts;
use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Posts::paginate(10);
        return view("admin.posts.index", compact("posts"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view("admin.posts.create", compact("categories"));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            "title" => "required",
            "slug" => "required|unique:posts,slug",
            "category_id" => "required",
            "image" => "nullable|image|max:2048",
        ]);

        if ($request->hasFile("image")) {
            $data["image_path"] = $request->file("image")->store("posts", "public");
        }

        Posts::create($data);

        return redirect()->route("admin.posts.index")->with("success", "Post creado exitosamente");
    }

    /**
     * Display the specified resource.
     */
    public function show(Posts $posts)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Posts $post)
    {
        $categories = Category::all();
        return view("admin.posts.edit", compact("post", "categories"));
    }

    public function update(Request $request, Posts $post)
    {
        $data = $request->validate([
            "title" => "required",
            "slug" => "required|unique:posts,slug," . $post->id,
            "category_id" => "required",
            "image" => "nullable|image|max:2048",
        ]);

        if ($request->hasFile("image")) {
            // Eliminar imagen anterior si existe
            if ($post->image_path && Storage::disk("public")->exists($post->image_path)) {
                Storage::disk("public")->delete($post->image_path);
            }
            $data["image_path"] = $request->file("image")->store("posts", "public");
        }

        $post->update($data);

        return redirect()->route("admin.posts.index")->with("success", "Post actualizado exitosamente");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Posts $post)
    {
        // Eliminar imagen si existe
        if ($post->image_path && Storage::disk("public")->exists($post->image_path)) {
            Storage::disk("public")->delete($post->image_path);
        }

        $post->delete();

        return redirect()->route("admin.posts.index")->with("success", "Post eliminado exitosamente");
    }
}
