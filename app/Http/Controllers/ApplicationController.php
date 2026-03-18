<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $applications = auth()->user()
            ->applications()
            ->with('category')
            ->latest()
            ->get();

        return view('applications.index', compact('applications'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('applications.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'category_id' => ['required', 'exists:categories,id'],
            'photo_before' => ['required', 'image', 'mimes:jpg,jpeg,png,bmp', 'max:10240'],
        ]);

        $validated['photo_before'] = $request->file('photo_before')->store('applications', 'public');
        $validated['user_id'] = auth()->id();
        $validated['status'] = Application::STATUS_NEW;

        Application::create($validated);

        return redirect()->route('applications.index')->with('status', 'Заявка успешно создана.');
    }

    public function destroy(Application $application)
    {
        abort_unless($application->user_id === auth()->id() || auth()->user()->is_admin, 403);

        if ($application->photo_before) {
            Storage::disk('public')->delete($application->photo_before);
        }

        if ($application->photo_after) {
            Storage::disk('public')->delete($application->photo_after);
        }

        $application->delete();

        return back()->with('status', 'Заявка удалена.');
    }
}
