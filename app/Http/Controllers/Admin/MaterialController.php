<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Models\Material;

class MaterialController extends Controller
{
    // -------------------------------------------------------
    // INDEX — Show Add Material page with saved materials list
    // -------------------------------------------------------
    public function index()
    {
        // STATIC DATA
        $materials = [
            ['_id' => 'mat1', 'materialId' => 'M001', 'name' => 'Plastic'],
            ['_id' => 'mat2', 'materialId' => 'M002', 'name' => 'Wood'],
            ['_id' => 'mat3', 'materialId' => 'M003', 'name' => 'Fabric'],
        ];

        // DYNAMIC (uncomment when DB ready)
        /*
        $materials = Material::orderBy('created_at', 'asc')
            ->get()
            ->map(fn($m) => [
                '_id'        => $m->id,
                'materialId' => $m->material_id,
                'name'       => $m->name,
            ])->toArray();
        */

        return view('admin.dashboard.filters.material', compact('materials'));
    }

    // -------------------------------------------------------
    // STORE — Save new material
    // -------------------------------------------------------
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        // DYNAMIC (uncomment when DB ready)
        /*
        // Auto-generate materialId like M001, M002 ...
        $lastMaterial = Material::orderByDesc('material_id')->first();
        $lastNum      = $lastMaterial ? (int) ltrim(substr($lastMaterial->material_id, 1), '0') : 0;
        $newId        = 'M' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);

        Material::create([
            'material_id' => $newId,
            'name'        => trim($request->name),
        ]);
        */

        return redirect()->route('admin.materials.index')
            ->with('success', 'Material added successfully!');
    }

    // -------------------------------------------------------
    // DESTROY — Delete a material
    // -------------------------------------------------------
    public function destroy($id)
    {
        // DYNAMIC (uncomment when DB ready)
        /*
        Material::findOrFail($id)->delete();
        */

        return redirect()->route('admin.materials.index')
            ->with('success', 'Material removed.');
    }
}