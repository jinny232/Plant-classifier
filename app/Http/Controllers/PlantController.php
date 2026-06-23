<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\Category;
use App\Models\ClassificationResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlantController extends Controller
{
    /**
     * Display the Harvest Library (Search/Filter by category)
     */
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = Plant::with(['category', 'detail']);

        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        $plants = $query->latest()->paginate(12);

        // CHANGED: library.index -> user.library.index
        return view('user.library.index', compact('plants', 'categories'));
    }

    /**
     * View Plant Detail
     */
    public function show($id)
    {
        $plant = Plant::with(['category', 'detail'])->findOrFail($id);

        // CHANGED: library.show -> user.library.show
        return view('user.library.show', compact('plant'));
    }

    /**
     * The "Identify Plant" page (Search by Image)
     */
    public function identify()
    {
        // Keep this as is if your identify file is in views/user/identify.blade.php
        return view('user.identify');
    }

    /**
     * Handle the Image Classification Upload
     */
   public function upload(Request $request)
{
    $request->validate(['plant_image' => 'required|image']);

    // 1. Get the file
    $image = $request->file('plant_image');

    // 2. Send it to your Python FastAPI (running on port 8001)
    $response = Http::attach(
        'file', file_get_contents($image), $image->getClientOriginalName()
    )->post('http://127.0.0.1:8001/predict');

    $result = $response->json();

    // 3. Save the result immediately to the database
    $classification = ClassificationResult::create([
        'user_id' => auth()->id(),
        'uploaded_image_path' => $image->store('user_uploads', 'public'),
        'result_label' => $result['label'],
        'confidence_score' => $result['confidence'],
    ]);

    return redirect()->route('plant.results', $classification->id);
}

    public function home()
{
    // You can fetch some featured plants to show on the home page
    $featuredPlants = \App\Models\Plant::with('detail')->latest()->take(3)->get();

    return view('user.home', compact('featuredPlants'));
}
public function results($id)
    {
        // Find the record or 404
        $result = ClassificationResult::findOrFail($id);

        return view('user.results', compact('result'));
    }

    /**
     * Show the user's previous identification attempts
     */
    public function history()
    {
        // Get only the logged-in user's history
        $history = ClassificationResult::where('user_id', auth()->id())
                    ->latest()
                    ->paginate(10);

        return view('user.history', compact('history'));
    }
}
