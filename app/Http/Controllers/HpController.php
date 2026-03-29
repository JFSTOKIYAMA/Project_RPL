<?php

namespace App\Http\Controllers;

use App\Models\Hp;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HpController extends Controller
{
    public function indexAndroid()
    {
        $hps = Hp::where('type', 'android')->get();
        return view('Hp.index_android', compact('hps'));
    }

    public function indexIphone()
    {
        $hps = Hp::where('type', 'iphone')->get();
        return view('Hp.index_iphone', compact('hps'));
    }

    public function createAndroid()
    {
        return view('Hp.create_android');
    }

    public function createIphone()
    {
        return view('Hp.create_iphone');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:android,iphone',
            'brand' => 'required|string|max:150',
            'model' => 'required|string|max:150',
            'price_per_day' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // normalize price to integer when provided
        if ($data['price_per_day']) {
            $data['price_per_day'] = (int) $data['price_per_day'];
        } else {
            $data['price_per_day'] = null;
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('hp_images', $filename, 'public');
            $data['image'] = 'hp_images/' . $filename;
        }

        try {
            Hp::create($data);
        } catch (\Exception $e) {
            // log the error and return back with input and message
            logger()->error('Failed to create Hp: '.$e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan HP. Silakan coba lagi.');
        }

        return redirect()->route('admin.dashboard')->with('success','HP berhasil ditambahkan');
    }

    public function manageIndex()
    {
        $hps = Hp::latest()->get();
        return view('Hp.manage', compact('hps'));
    }

    public function edit($id)
    {
        $hp = Hp::findOrFail($id);
        return view('Hp.edit', compact('hp'));
    }

    public function update(Request $request, $id)
    {
        $hp = Hp::findOrFail($id);

        $data = $request->validate([
            'brand' => 'required|string|max:150',
            'model' => 'required|string|max:150',
            'price_per_day' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // normalize price to integer when provided
        if ($data['price_per_day']) {
            $data['price_per_day'] = (int) $data['price_per_day'];
        } else {
            $data['price_per_day'] = null;
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($hp->image) {
                $oldFile = storage_path('app/public/' . $hp->image);
                if (file_exists($oldFile)) {
                    unlink($oldFile);
                }
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('hp_images', $filename, 'public');
            $data['image'] = 'hp_images/' . $filename;
        }

        try {
            $hp->update($data);
        } catch (\Exception $e) {
            logger()->error('Failed to update Hp: '.$e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat mengubah HP. Silakan coba lagi.');
        }

        return redirect()->route('hp.manage')->with('success','HP berhasil diubah');
    }

    public function destroy($id)
    {
        $hp = Hp::findOrFail($id);

        // Delete image if exists
        if ($hp->image) {
            $file = storage_path('app/public/' . $hp->image);
            if (file_exists($file)) {
                unlink($file);
            }
        }

        $hp->delete();

        return redirect()->route('hp.manage')->with('success','HP berhasil dihapus');
    }
}
