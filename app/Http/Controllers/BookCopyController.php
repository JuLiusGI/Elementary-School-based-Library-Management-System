<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookCopyRequest;
use App\Models\Book;
use App\Models\BookCopy;
use App\Services\AccessionNumberService;
use Illuminate\Http\Request;

class BookCopyController extends Controller
{
    public function store(StoreBookCopyRequest $request, Book $book, AccessionNumberService $accessionService)
    {
        $copyCount = $request->validated('copies');
        $currentMax = $book->copies()->max('copy_number') ?? 0;

        for ($i = 1; $i <= $copyCount; $i++) {
            $book->copies()->create([
                'accession_number' => $accessionService->generate(),
                'copy_number' => $currentMax + $i,
                'condition' => $request->validated('condition'),
                'status' => 'available',
                'acquisition_type' => $request->validated('acquisition_type'),
                'acquisition_date' => $request->validated('acquisition_date'),
                'shelf_location' => $request->validated('shelf_location'),
            ]);
        }

        $book->update([
            'total_copies' => $book->copies()->count(),
            'available_copies' => $book->copies()->available()->count(),
        ]);

        return redirect()->route('books.show', $book)->with('success', $copyCount.' '.str('copy')->plural($copyCount).' added.');
    }

    public function edit(BookCopy $copy)
    {
        $copy->load('book');

        return view('copies.edit', compact('copy'));
    }

    public function update(Request $request, BookCopy $copy)
    {
        $validated = $request->validate([
            'condition' => ['required', 'in:new,good,fair,poor,damaged'],
            'shelf_location' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $copy->update($validated);

        return redirect()->route('books.show', $copy->book)->with('success', 'Copy updated.');
    }

    public function updateStatus(Request $request, BookCopy $copy)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:available,lost,damaged,withdrawn'],
            'status_notes' => ['nullable', 'string'],
        ]);

        $copy->update([
            'status' => $validated['status'],
            'status_notes' => $validated['status_notes'] ?? null,
            'status_changed_at' => now(),
            'status_changed_by' => auth()->id(),
        ]);

        $book = $copy->book;
        $book->update([
            'available_copies' => $book->copies()->available()->count(),
        ]);

        return redirect()->route('books.show', $book)->with('success', 'Copy status changed to '.$validated['status'].'.');
    }

    public function destroy(BookCopy $copy)
    {
        $activeBorrowing = $copy->borrowings()->whereNull('returned_at')->exists();

        if ($activeBorrowing) {
            return back()->with('error', 'Cannot delete copy with active borrowing.');
        }

        $book = $copy->book;
        $copy->delete();

        $book->update([
            'total_copies' => $book->copies()->count(),
            'available_copies' => $book->copies()->available()->count(),
        ]);

        return redirect()->route('books.show', $book)->with('success', 'Copy removed.');
    }
}
