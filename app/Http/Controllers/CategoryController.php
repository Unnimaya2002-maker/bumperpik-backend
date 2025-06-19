<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:category list')->only('index');
        $this->middleware('can:category create')->only(['create','store']);
        $this->middleware('can:category edit')->only(['edit','update']);
        $this->middleware('can:category delete')->only('destroy');
        $this->middleware('can:category view')->only('show');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with('children')->whereNull('parent_id')->latest()->get();
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'icon' => 'required|file|mimes:jpg,jpeg,png|max:2048|dimensions:width=16,height=16',
            'subcategories.*.name' => 'nullable|string|max:255',
            'subcategories.*.slug' => 'nullable|string|max:255|unique:categories,slug',
        ]);

        if ($request->has('icon')) {
            $image = Storage::disk('s3')->putFile('categories', $request->file('icon'), 'public');
        }

        $category = Category::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'image' => $image ?? null,
        ]);

        if ($request->has('subcategories')) {
            foreach ($request->subcategories as $sub) {
                if (!empty($sub['name'])) {
                    Category::create([
                        'name' => $sub['name'],
                        'slug' => $sub['slug'],
                        'parent_id' => $category->id,
                    ]);
                }
            }
        }

        return redirect()->route('categories.index')->with('success', 'Category created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug,' . $category->id,
            'icon' => [
            $category->image ? 'nullable' : 'required',
                'file',
                'mimes:jpg,jpeg,png',
                'max:2048',
                'dimensions:width=16,height=16',
            ],
            'subcategories' => 'nullable|array',
            'subcategories.*.name' => 'nullable|string|max:255',
        ]);

        $category->name = $request->name;
        $category->slug = $request->slug ?? null;

        if ($request->has('icon')) {
            if ($category->image && Storage::disk('s3')->exists($category->image)) {
                Storage::disk('s3')->delete($category->image);
            }

            $category->image = Storage::disk('s3')->putFile('categories', $request->file('icon'), 'public');
        }

        $category->save();

        if ($request->has('subcategories')) {
            foreach ($request->subcategories as $index => $sub) {
                if (!empty($sub['slug'])) {
                    $subId = Category::where('parent_id', $category->id)
                        ->where('slug', $sub['slug'])
                        ->first()?->id ?? 'NULL';

                    $request->validate([
                        "subcategories.$index.slug" => 'nullable|string|max:255|unique:categories,slug,' . $subId,
                    ]);
                }
            }
        }

        $submittedSubSlugs = collect($request->input('subcategories', []))->pluck('slug')->filter()->toArray();

        $existingSubIds = $category->children->pluck('id', 'slug')->toArray();

        $subSlugsToDelete = array_diff(array_keys($existingSubIds), $submittedSubSlugs);
        if (!empty($subSlugsToDelete)) {
            Category::whereIn('id', array_values(array_intersect_key($existingSubIds, array_flip($subSlugsToDelete))))
                ->delete();
        }

        if ($request->has('subcategories')) {
            foreach ($request->subcategories as $sub) {
                if (!empty($sub['name'])) {
                    Category::updateOrCreate(
                        ['slug' => $sub['slug'], 'parent_id' => $category->id],
                        [
                            'name' => $sub['name'],
                            'parent_id' => $category->id,
                            'slug' => $sub['slug'],
                        ]
                    );
                }
            }
        }

        return redirect()->route('categories.index')->with('success', 'Category and subcategories updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted.');
    }
}
