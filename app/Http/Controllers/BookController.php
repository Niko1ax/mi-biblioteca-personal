<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\FilterBookRequest;

class BookController extends Controller
{
   
public function index(FilterBookRequest $request)
    {
        $filters = $request->validated();

        $genres = Genre::orderBy('name')->get();

        $books = $request->user()
            ->books()
            ->with('genre')
            ->filter($filters)
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', compact(
            'books',
            'genres',
            'filters'
        ));
    }

    public function create()
    {
        Gate::authorize('create', Book::class);

        $genres = Genre::orderBy('name')->get();

        return view('books.create', compact('genres'));
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();

        $data['read_at'] = $data['status'] === Book::STATUS_READ
            ? now()
            : null;

        if ($data['status'] !== Book::STATUS_READ) {
            $data['rating'] = null;
        }

        $request->user()->books()->create($data);

        return redirect()
            ->route('books.index')
            ->with('success', 'El libro fue agregado correctamente.');
    }

    public function show(Book $book)
    {
        Gate::authorize('view', $book);

        $book->load('genre');

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        Gate::authorize('update', $book);

        $genres = Genre::orderBy('name')->get();

        return view('books.edit', compact('book', 'genres'));
    }

    public function update(UpdateBookRequest $request, Book $book)
    {
        $data = $request->validated();

        if ($data['status'] === Book::STATUS_READ) {

            $data['read_at'] = $book->status === Book::STATUS_READ
                ? ($book->read_at ?? now())
                : now();

        } else {

            $data['read_at'] = null;
            $data['rating'] = null;

        }

        $book->update($data);

        return redirect()
            ->route('books.index')
            ->with('success', 'El libro fue actualizado correctamente.');
    }

    public function destroy(Book $book)
    {
        Gate::authorize('delete', $book);

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'El libro fue eliminado correctamente.');
    }
}
