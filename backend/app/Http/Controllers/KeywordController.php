<?php

namespace App\Http\Controllers;

use App\Models\Keyword;
use Illuminate\Http\Request;

class KeywordController extends Controller
{
    public function index()
    {
        $keywords = Keyword::all();
        return response()->json($keywords);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:keywords,name',
        ]);

        $keyword = Keyword::create([
            'name' => $request->name,
        ]);

        return response()->json($keyword, 201);
    }

    // 🔥 Nuevo método para eliminar una palabra clave
    public function destroy($id)
    {
        $keyword = Keyword::findOrFail($id);
        $keyword->delete();

        return response()->json(['message' => 'Keyword eliminada correctamente']);
    }
}
