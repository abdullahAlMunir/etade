<?php

namespace App\Http\Controllers\Backend;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    function index() {
    }
    function create() {
        $categories = Category::where("status", true)->latest()->get();
        return view("backend.products.create", compact("categories"));
    }
    function store() {


        $featuredImage = null;

        Product::create();

    }
}
