<?php

namespace App\Http\Controllers;

use App\Models\ChartNote;
use Illuminate\Http\Request;

class ChartNoteController extends Controller
{
    public function __invoke(Request $request, string $id) {
        $query = ChartNote::where('chart_name', $id)->first();
        if (!$query) {
            ChartNote::create([
                'chart_name' => $id,
                'note' => $request->input('note')
            ]);
        } else {
            $query->note = $request->input('note');
            $query->save();
        }
        return redirect()->back()->with('success', 'Catatan sudah ditambahkan');
    }
}
