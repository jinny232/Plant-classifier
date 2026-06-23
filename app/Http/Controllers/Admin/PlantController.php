<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use App\Models\Category;
use App\Models\PlantDetail;
use Illuminate\Http\Request;

class PlantController extends Controller
{
    public function index() {
        $plants = Plant::with('category')->latest()->paginate(10);
        return view('admin.plants.index', compact('plants'));
    }

    public function create() {
        $categories = Category::all();
        return view('admin.plants.create', compact('categories'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg|max:2048',
            'scientific_name' => 'required',
        ]);

        // 1. Handle Image
        $imagePath = $request->file('image') ? $request->file('image')->store('plants', 'public') : null;

        // 2. Create the Plant
        $plant = Plant::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'image' => $imagePath,
        ]);

        // 3. Create the Details (Second Table)
        PlantDetail::create([
            'plant_id' => $plant->id,
            'scientific_name' => $request->scientific_name,
            'description' => $request->description,
            'harvest_info' => $request->harvest_info,
        ]);

        return redirect()->route('admin.plants.index')->with('success', 'Plant added to library!');
    }
}
