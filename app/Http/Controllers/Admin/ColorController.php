<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Models\Color;

class ColorController extends Controller
{
    // -------------------------------------------------------
    // INDEX — Show Add Color page with saved colors list
    // -------------------------------------------------------
    public function index()
    {
        // STATIC DATA
        $colors = [
            ['_id' => 'col1', 'colorId' => 'C001', 'name' => 'gfhtgh',  'hexCode' => '#884444'],
            ['_id' => 'col2', 'colorId' => 'C002', 'name' => 'Green',   'hexCode' => '#22c55e'],
            ['_id' => 'col3', 'colorId' => 'C003', 'name' => 'Blue',    'hexCode' => '#3b82f6'],
        ];

        // DYNAMIC (uncomment when DB ready)
        /*
        $colors = Color::orderBy('created_at', 'asc')
            ->get()
            ->map(fn($c) => [
                '_id'     => $c->id,
                'colorId' => $c->color_id,
                'name'    => $c->name,
                'hexCode' => $c->hex_code,
            ])->toArray();
        */

        $editColor = null; // no pre-fill on fresh load

        return view('admin.dashboard.filters.color', compact('colors', 'editColor'));
    }

    // -------------------------------------------------------
    // EDIT — Pre-fill form with existing color
    // -------------------------------------------------------
    public function edit($id)
    {
        // STATIC — find from static list
        $allColors = [
            ['_id' => 'col1', 'colorId' => 'C001', 'name' => 'gfhtgh',  'hexCode' => '#884444'],
            ['_id' => 'col2', 'colorId' => 'C002', 'name' => 'Green',   'hexCode' => '#22c55e'],
            ['_id' => 'col3', 'colorId' => 'C003', 'name' => 'Blue',    'hexCode' => '#3b82f6'],
        ];
        $editColor = collect($allColors)->firstWhere('_id', $id);
        $colors    = $allColors;

        // DYNAMIC (uncomment when DB ready)
        /*
        $editColor = Color::findOrFail($id);
        $editColor = [
            '_id'     => $editColor->id,
            'colorId' => $editColor->color_id,
            'name'    => $editColor->name,
            'hexCode' => $editColor->hex_code,
        ];
        $colors = Color::orderBy('created_at','asc')
            ->get()
            ->map(fn($c) => [
                '_id'     => $c->id,
                'colorId' => $c->color_id,
                'name'    => $c->name,
                'hexCode' => $c->hex_code,
            ])->toArray();
        */

        return view('admin.dashboard.filters.color', compact('colors', 'editColor'));
    }

    // -------------------------------------------------------
    // STORE — Save new color
    // -------------------------------------------------------
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'hexCode' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        // DYNAMIC (uncomment when DB ready)
        /*
        // Auto-generate colorId like C001, C002 ...
        $lastColor = Color::orderByDesc('color_id')->first();
        $lastNum   = $lastColor ? (int) ltrim(substr($lastColor->color_id, 1), '0') : 0;
        $newId     = 'C' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);

        Color::create([
            'color_id' => $newId,
            'name'     => trim($request->name),
            'hex_code' => strtoupper($request->hexCode),
        ]);
        */

        return redirect()->route('admin.colors.index')
            ->with('success', 'Color added successfully!');
    }

    // -------------------------------------------------------
    // UPDATE — Update existing color
    // -------------------------------------------------------
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'hexCode' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        // DYNAMIC (uncomment when DB ready)
        /*
        $color = Color::findOrFail($id);
        $color->update([
            'name'     => trim($request->name),
            'hex_code' => strtoupper($request->hexCode),
        ]);
        */

        return redirect()->route('admin.colors.index')
            ->with('success', 'Color updated successfully!');
    }
}