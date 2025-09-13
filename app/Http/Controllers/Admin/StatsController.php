<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StatsService;
use App\Models\Category;

class StatsController extends Controller
{
    public function index(StatsService $svc)
    {
        $year = (int) request('year', now()->year);
        $categoryId = request('category_id') ? (int)request('category_id') : null;
        $priority = request('priority') ?: null;

        $data = $svc->metrics($year, $categoryId, $priority);
        $roleTitle = 'Admin';
        $categories = Category::orderBy('name')->get(['id','name']);

        return view('stats.index', compact('data','roleTitle','categories','year','categoryId','priority'));
    }
}
