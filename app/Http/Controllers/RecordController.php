<?php

namespace App\Http\Controllers;

use App\Models\Record;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class RecordController extends Controller
{
    public function index()
    {
        $records = Record::where('user_id', Auth::id())
            ->orderBy('date', 'desc')
            ->get();

        $weights = $records->sortBy('date')->map(fn($r) => [
            'date' => $r->date->format('Y-m-d'),
            'weight' => $r->weight,
        ])->values();

        return view('dashboard', compact('records', 'weights'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date'          => 'required|date',
            'weight'        => 'nullable|numeric|between:0,300',
            'practice_memo' => 'nullable|string|max:1000',
            'meal_memo'     => 'nullable|string|max:1000',
            'image'         => 'nullable|image|max:5120',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = uniqid() . '.jpg';
            $dir = storage_path('app/public/records');
            File::ensureDirectoryExists($dir);
            $img = imagecreatefromstring(file_get_contents($file->getRealPath()));
            $w = imagesx($img);
            $h = imagesy($img);
            $ratio = min(800/$w, 800/$h, 1);
            $nw = (int)($w * $ratio);
            $nh = (int)($h * $ratio);
            $resized = imagecreatetruecolor($nw, $nh);
            imagecopyresampled($resized, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagejpeg($resized, $dir . '/' . $filename, 80);
            imagedestroy($img);
            imagedestroy($resized);
            $imagePath = 'records/' . $filename;
        }

        Record::updateOrCreate(
            ['user_id' => Auth::id(), 'date' => $validated['date']],
            [
                'weight'        => $validated['weight'] ?? null,
                'practice_memo' => $validated['practice_memo'] ?? null,
                'meal_memo'     => $validated['meal_memo'] ?? null,
                'image_path'    => $imagePath,
                'fatigue'          => $request->input('fatigue'),
            ]
        );

        return back()->with('success', 'お疲れ様！記録を保存しました');
    }

    public function destroy(Record $record)
    {
        if ($record->user_id !== Auth::id()) {
            abort(403);
        }
        if ($record->image_path) {
            File::delete(storage_path('app/public/' . $record->image_path));
        }
        $record->delete();
        return back()->with('success', '記録を削除しました');
    }
}
