<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BookController extends Controller
{
    public function index()
    { 
        return view('book');
    }

   public function store(Request $request)
{
    $path = storage_path('books.json');

    $books = [];

    if (File::exists($path)) {
        $books = json_decode(File::get($path), true);
    }

    $books[] = [
        'id' => count($books) + 1,
        'judul' => $request->judul,
        'penulis' => $request->penulis
    ];

    File::put($path, json_encode($books, JSON_PRETTY_PRINT));

    return response()->json([
        'success' => true,
        'message' => 'Buku berhasil ditambahkan.'
    ]);
}
    public function getBooks()
{
    $path = storage_path('books.json');

    if (!File::exists($path)) {
        return response()->json([]);
    }

    $books = json_decode(File::get($path), true);

    return response()->json($books);
}
public function update(Request $request, int $id)
{
    $path = storage_path('books.json');

    $books = json_decode(File::get($path), true);

    foreach ($books as &$book) {

        if ($book['id'] == $id) {

            $book['judul'] = $request->judul;
            $book['penulis'] = $request->penulis;

        }

    }

    File::put(
        $path,
        json_encode($books, JSON_PRETTY_PRINT)
    );

    return response()->json([
        'success' => true,
        'message' => 'Buku berhasil diupdate.'
    ]);
}
public function destroy(int $id)
{
    $path = storage_path('books.json');

    $books = json_decode(File::get($path), true);

    $books = array_filter($books, function ($book) use ($id) {

        return $book['id'] != $id;

    });

    File::put(
        $path,
        json_encode(array_values($books), JSON_PRETTY_PRINT)
    );

    return response()->json([
        'success' => true,
        'message' => 'Buku berhasil dihapus.'
    ]);
}

}
