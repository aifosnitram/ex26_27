<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Resources\CategoryResource;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with(['incident', 'user'])->get();
        return CategoryResource::collection($categories)->additional(['meta' => 'Llista de categories trobades correctament']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $category = Category::create(
            [
                'name' => $request->name,
                'user' => $request->user()->email,
                'description' => $request->description,
                'priority' => $request->priority,
            ]
        );
        return (new CategoryResource($category))->additional(['meta' => 'Categoria creada correctament']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $category->load('incident')->load('user');
        return (new CategoryResource($category))->additional(['meta' => 'Categoria trobada correctament']);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);
        $category->update($request->only(['name', 'description']));
        return (new CategoryResource($category))->additional(['meta' => 'Categoria actualitzada correctament']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Find a category by its ID or name.
     */
    public function find($value)
    {
        $category = is_numeric($value)
            ? Category::findOrFail($value)  // Cerca per 'id'
            : Category::where('name', $value)->firstOrFail(); // Cerca per 'name'
        return (new CategoryResource($category))->additional(['meta' => 'Categoria trobada correctament']);
    }
    public function findById($id)
    {
        $category = Category::findOrFail($id); // Cerca per id
        return (new CategoryResource($category))->additional(['meta' => 'Categoria trobada per ID']);
    }

    public function findByName($name)
    {
        $category = Category::where('name', $name)->firstOrFail(); // Cerca per name
        return (new CategoryResource($category))->additional(['meta' => 'Categoria trobada per nom']);
    }
}
