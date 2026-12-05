<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get all Categories 
        $categories = Category::all();
        return response()->json([
            'status' => 'success',
            'message' => 'Categories retrieved successfully',
            'data' => $categories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate the request
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        // Generate slug 
        $slug = Str::slug($request->name, '-');

        // Check if slug is unique 
        $count = Category::where('slug', $slug)->count();
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }
        
        // create a new category
        $category = Category::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'is_active' => $request->is_active ?? true,
            'parent_id' => $request->parent_id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Category created successfully',
            'data' => $category
        ], 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
        $category->load('parent', 'children');
        // return the category as json
        return response()->json([
            'status' => 'success',
            'message' => 'Category retrieved successfully',
            'data' => $category
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        //
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        if($request->has('name') && $request->name !== $category->name) {
            // Generate slug 
            $slug = Str::slug($request->name, '-');

            // Check if slug is unique 
            $count = Category::where('slug', $slug)->where('id', '!=', $category->id)->count();
            if ($count > 0) {
                $slug = $slug . '-' . ($count + 1);
            } 
            $category->name = $request->name;
            $category->slug = $slug;
        }
        if($request->has('parent_id') && $request->parent_id !== $category->parent_id) {
            $category->parent_id = $request->parent_id;
        }

        if($request->has('description') && $request->description !== $category->description) {
            $category->description = $request->description;
        }

        if($request->has('is_active') && $request->is_active !== $category->is_active) {
            $category->is_active = $request->is_active;
        }

        // save the category
        $category->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Category updated successfully',
            'data' => $category
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // check if the category has children
        foreach($category->children as $child) {
            $child->parent_id = $category->parent_id;
            $child->save();
        }


        $category->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Category deleted successfully',
        ]);
    }

    // get all products in categories 
    public function products(Category $category)
    {
        $category->load('products');
        return response()->json([
            'status' => 'success',
            'message' => 'Products of Category retrieved successfully',
            'data' => $category->products
        ]);
    }
}
