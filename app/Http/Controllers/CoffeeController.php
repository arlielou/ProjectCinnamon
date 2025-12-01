<?php

namespace App\Http\Controllers;

use App\Models\Coffee;
use Illuminate\Http\Request;

class CoffeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $coffees = Coffee::with('category')->get();
        return view('coffees.index', compact('coffees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('coffees.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        Coffee::create($request->all());

        return redirect()->route('coffees.index')->with('success', 'Coffee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Coffee $coffee)
    {
        return view('coffees.show', compact('coffee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coffee $coffee)
    {
        $categories = \App\Models\Category::all();
        return view('coffees.edit', compact('coffee', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Coffee $coffee)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $coffee->update($request->all());

        return redirect()->route('coffees.index')->with('success', 'Coffee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coffee $coffee)
    {
        
        $coffee->delete();
        return redirect()->route('coffees.index')->with('success', 'Coffee deleted successfully.');
    }
}
