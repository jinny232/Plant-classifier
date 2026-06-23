<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminController extends Controller
{

 public function index()
{
    $plantCount = \App\Models\Plant::count();
    $categoryCount = \App\Models\Category::count();

    // If you don't have an Identification model yet, just use 0
    // Once you build the AI history, replace 0 with \App\Models\Identification::count();
    $scanCount = 0;

    return view('admin.dashboard', compact('plantCount', 'categoryCount', 'scanCount'));
}
public function showLogs()
{
    $logs = \App\Models\ActivityLog::with('user')->latest()->paginate(15);
    return view('admin.logs.index', compact('logs'));
}
}
