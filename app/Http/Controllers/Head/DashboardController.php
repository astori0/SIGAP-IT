<?php

namespace App\Http\Controllers\Head;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\StatsService;
use App\Models\Category;


class DashboardController extends Controller
{
    public function index(StatsService $svc)
    {
        $year = (int) request('year', now()->year);
        $categoryId = request('category_id') ? (int)request('category_id') : null;
        $priority = request('priority') ?: null; // 'medium'|'high'|null

        $data = $svc->metrics($year, $categoryId, $priority);
        $roleTitle = 'Kepala Dinas';
        $categories = Category::orderBy('name')->get(['id','name']);

        return view('stats.index', compact('data','roleTitle','categories','year','categoryId','priority'));
    }
}
