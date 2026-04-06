<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use App\Models\Category;
use App\Services\AccessionNumberService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['subject', 'gradeLevel']);

        if ($search = $request->input('search')) {
            $query->search($search);
        }

        if ($subjectId = $request->input('subject_id')) {
            $query->where('subject_id', $subjectId);
        }

        if ($gradeLevelId = $request->input('grade_level_id')) {
            $query->where('grade_level_id', $gradeLevelId);
        }

        if ($materialType = $request->input('material_type')) {
            $query->where('material_type', $materialType);
        }

        if ($status = $request->input('status')) {
            if ($status === 'available') {
                $query->where('available_copies', '>', 0);
            } elseif ($status === 'unavailable') {
                $query->where('available_copies', 0);
            }
        }

        $sortField = $request->input('sort', 'title');
        $sortDir = $request->input('dir', 'asc');
        $allowedSorts = ['title', 'author', 'created_at', 'total_copies'];
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDir === 'desc' ? 'desc' : 'asc');
        }

        $books = $query->paginate(15)->withQueryString();

        $subjects = Category::subjects()->active()->get();
        $gradeLevels = Category::gradeLevels()->active()->get();

        return view('books.index', compact('books', 'subjects', 'gradeLevels'));
    }

    public function create()
    {
        $subjects = Category::subjects()->active()->get();
        $gradeLevels = Category::gradeLevels()->active()->get();

        return view('books.create', compact('subjects', 'gradeLevels'));
    }

    public function store(StoreBookRequest $request, AccessionNumberService $accessionService)
    {
        $book = Book::create($request->safe()->except(['initial_copies', 'condition', 'acquisition_type', 'acquisition_date', 'shelf_location']));

        $copyCount = $request->validated('initial_copies');
        for ($i = 1; $i <= $copyCount; $i++) {
            $book->copies()->create([
                'accession_number' => $accessionService->generate(),
                'copy_number' => $i,
                'condition' => $request->validated('condition'),
                'status' => 'available',
                'acquisition_type' => $request->validated('acquisition_type'),
                'acquisition_date' => $request->validated('acquisition_date'),
                'shelf_location' => $request->validated('shelf_location'),
            ]);
        }

        $book->update([
            'total_copies' => $copyCount,
            'available_copies' => $copyCount,
        ]);

        return redirect()->route('books.show', $book)->with('success', 'Book added with '.$copyCount.' '.str('copy')->plural($copyCount).'.');
    }

    public function show(Book $book)
    {
        $book->load(['subject', 'gradeLevel', 'copies' => fn ($q) => $q->orderBy('copy_number')]);

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $subjects = Category::subjects()->active()->get();
        $gradeLevels = Category::gradeLevels()->active()->get();

        return view('books.edit', compact('book', 'subjects', 'gradeLevels'));
    }

    public function update(UpdateBookRequest $request, Book $book)
    {
        $book->update($request->validated());

        return redirect()->route('books.show', $book)->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        $activeBorrowings = $book->copies()->whereHas('borrowings', fn ($q) => $q->whereNull('returned_at'))->exists();

        if ($activeBorrowings) {
            return back()->with('error', 'Cannot delete book with active borrowings.');
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}
