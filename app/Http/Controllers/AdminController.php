<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        abort_unless(auth()->user()->is_admin, 403);

        $applications = Application::query()
            ->with(['user', 'category'])
            ->latest()
            ->get();

        $categories = Category::withCount('applications')->orderBy('name')->get();

        return view('admin.index', compact('applications', 'categories'));
    }

    public function updateApplication(Request $request, Application $application)
    {
        abort_unless(auth()->user()->is_admin, 403);

        if ($application->status !== Application::STATUS_NEW) {
            return back()->withErrors(['admin' => 'Можно изменять только новые заявки.']);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:' . Application::STATUS_RESOLVED . ',' . Application::STATUS_REJECTED],
            'photo_after' => ['nullable', 'image', 'mimes:jpg,jpeg,png,bmp', 'max:10240'],
        ]);

        if ($validated['status'] === Application::STATUS_RESOLVED && !$request->hasFile('photo_after')) {
            return back()->withErrors(['photo_after' => 'Для статуса "Решена" нужно загрузить фото-подтверждение.']);
        }

        if ($request->hasFile('photo_after')) {
            if ($application->photo_after) {
                Storage::disk('public')->delete($application->photo_after);
            }

            $application->photo_after = $request->file('photo_after')->store('applications', 'public');
        }

        $application->status = $validated['status'];
        $application->resolved_at = $validated['status'] === Application::STATUS_RESOLVED ? now() : null;
        $application->save();

        return back()->with('status', 'Статус заявки обновлён.');
    }

    public function storeCategory(Request $request)
    {
        abort_unless(auth()->user()->is_admin, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ]);

        Category::create($validated);

        return back()->with('status', 'Категория добавлена.');
    }

    public function destroyCategory(Category $category)
    {
        abort_unless(auth()->user()->is_admin, 403);

        foreach ($category->applications as $application) {
            if ($application->photo_before) {
                Storage::disk('public')->delete($application->photo_before);
            }

            if ($application->photo_after) {
                Storage::disk('public')->delete($application->photo_after);
            }
        }

        $category->delete();

        return back()->with('status', 'Категория и связанные заявки удалены.');
    }
}
