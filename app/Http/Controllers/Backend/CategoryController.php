<?php

namespace App\Http\Controllers\Backend;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();
        return view("backend.categories.index", compact("categories"));
    }

    function store(Request $request)
    {
        $request->validate([
            "title" => "required|min:3",
            "icon" => "nullable|max:2048|mimes:png,jpg,webp",
        ]);

        $fileName = null;

        if ($request->hasFile('icon')) {
            $fileName = $request->file('icon')->store('category', 'public');
        }



        $category = Category::create([
            "title" => $request->title,
            "slug" => Str::slug($request->title),
            "icon" => $fileName
        ]);

        if ($category) {
            return redirect()->back()->with('msg', [
                'res' => 'Category Added.',
                'icon' => 'success'
            ]);
        }
    }

    function delete(Category $category)
    {
        if (Storage::disk("public")->exists($category->icon)) {
            Storage::disk("public")->delete($category->icon);
        }
        $category->delete();

        return back()->with("msg", [
            "res" => "Category has been deleted.",
            "icon" => "success"
        ]);
    }
}
