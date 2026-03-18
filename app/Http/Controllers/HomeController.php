<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{
    public function index()
    {
        $latestResolved = Application::query()
            ->with(['category', 'user'])
            ->resolved()
            ->latest('resolved_at')
            ->take(4)
            ->get();

        $stats = $this->buildStats();

        return view('home', compact('latestResolved', 'stats'));
    }

    public function stats(): JsonResponse
    {
        return response()->json($this->buildStats());
    }

    private function buildStats(): array
    {
        return [
            'users' => User::count(),
            'resolved' => Application::resolved()->count(),
        ];
    }
}
