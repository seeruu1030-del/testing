<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = DB::table('sliders')->orderBy('order')->get();
        return view('admin.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.sliders.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'image' => 'nullable|url', // Simplify for now
        ]);

        DB::table('sliders')->insert([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $request->image,
            'button_primary_text' => $request->button_primary_text,
            'button_primary_url' => $request->button_primary_url,
            'button_outline_text' => $request->button_outline_text,
            'button_outline_url' => $request->button_outline_url,
            'order' => $request->order ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider berhasil ditambahkan');
    }

    public function edit($id)
    {
        $slider = DB::table('sliders')->where('id', $id)->first();
        return view('admin.sliders.edit', compact('slider'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
        ]);

        DB::table('sliders')->where('id', $id)->update([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $request->image,
            'button_primary_text' => $request->button_primary_text,
            'button_primary_url' => $request->button_primary_url,
            'button_outline_text' => $request->button_outline_text,
            'button_outline_url' => $request->button_outline_url,
            'order' => $request->order ?? 0,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider berhasil diperbarui');
    }

    public function destroy($id)
    {
        DB::table('sliders')->where('id', $id)->delete();
        return redirect()->route('admin.sliders.index')->with('success', 'Slider berhasil dihapus');
    }
}
