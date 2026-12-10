<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Book;

class RankingController extends Controller
{
    public function index(): View
    {
        $rankedBooks = Book::withAvg('raviews', 'rating')
            ->withCount('raviews')
            ->has('reviews')
            ->orderByDesc('raviews_avg_rating')
            ->orderByDesc('raviews_count')
            ->take(10)
            ->get();

        return view('ranking.index', compact('rankedBooks'));
    }
}