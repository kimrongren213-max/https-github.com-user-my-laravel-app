<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index()
    {
        $positions = Position::latest()->paginate(10);
        return view('admin.positions.index', compact('positions'));
    }

    public function create()
    {
        return view('admin.positions.create');
    }

    public function store(Request $request)
    {
        // 1. ដក required ចចេញពី base_salary
        $request->validate([
            'name' => 'required|unique:positions,name',
            'base_salary' => 'nullable|numeric|min:0', // ដាក់ nullable ជំនួស required
        ]);

        // 2. កំណត់តម្លៃលំនាំដើម (Default)
        $data = $request->all();
        
        // បើមិនបានបញ្ចូល base_salary ទេ ឱ្យវាស្មើ 0
        if (!$request->filled('base_salary')) {
            $data['base_salary'] = 0;
        }

        Position::create($data);

        return redirect()->route('settings.index')->with('success', 'Position added successfully!');
    }

    public function edit(Position $position)
    {
        return view('admin.positions.edit', compact('position'));
    }

    public function update(Request $request, Position $position)
    {
        $request->validate([
            'name' => 'required|unique:positions,name,' . $position->id,
            'base_salary' => 'required|numeric|min:0',
        ]);

        $position->update($request->all());

        return redirect()->route('positions.index')->with('success', 'Position updated successfully!');
    }

    public function destroy(Position $position)
    {
        $position->delete();
        return back()->with('success', 'Position deleted successfully!');
    }
}