<?php

namespace App\Http\Controllers;

use App\Models\Commune;

class DatabaseController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $communes = $user->isExecution()
            ? Commune::where('name', $user->commune)->get()
            : Commune::orderBy('name')->get();

        return view('database.index', compact('communes'));
    }
}
