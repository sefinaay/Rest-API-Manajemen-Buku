<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Http\Resources\BookResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    // GET /api/books - Tampilkan semua buku
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return new BookResource(true, 'List Data Buku', $books);
    }

    // POST /api/books - Tambah buku baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'     => 'required|string|max:255',
            'author'    => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'year'      => 'required|digits:4|integer',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $book = Book::create($request->all());
        return new BookResource(true, 'Buku Berhasil Ditambahkan!', $book);
    }

    // GET /api/books/{id} - Detail buku by ID
    public function show($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['success' => false, 'message' => 'Buku Tidak Ditemukan!'], 404);
        }

        return new BookResource(true, 'Detail Data Buku!', $book);
    }

    // PUT /api/books/{id} - Update buku
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title'     => 'required|string|max:255',
            'author'    => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'year'      => 'required|digits:4|integer',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $book = Book::find($id);

        if (!$book) {
            return response()->json(['success' => false, 'message' => 'Buku Tidak Ditemukan!'], 404);
        }

        $book->update($request->all());
        return new BookResource(true, 'Buku Berhasil Diubah!', $book);
    }

    // DELETE /api/books/{id} - Hapus buku
    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['success' => false, 'message' => 'Buku Tidak Ditemukan!'], 404);
        }

        $book->delete();
        return new BookResource(true, 'Buku Berhasil Dihapus!', null);
    }
}