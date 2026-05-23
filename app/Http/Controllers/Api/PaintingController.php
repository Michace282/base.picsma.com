<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Painting;
use App\Models\Site;
use Illuminate\Http\Request;

class PaintingController extends Controller
{
    public function index(Request $request)
    {
        $site = Site::where('api_token', $request->site_token)->firstOrFail();

        return Painting::query()
            ->where('white_label', true)
            ->when($site->allowed_authors, fn($q) => $q->whereIn('author_id', $site->allowed_authors))
            ->when($site->allowed_styles, fn($q) => $q->whereIn('style', $site->allowed_styles))
            ->when($site->allowed_collections, fn($q) => $q->whereHas('collections', fn($q2) => $q2->whereIn('id', $site->allowed_collections)))
            ->get();
    }
}