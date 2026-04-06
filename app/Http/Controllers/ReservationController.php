<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(
        private ReservationService $reservationService,
    ) {}

    public function index(Request $request)
    {
        $query = Reservation::with(['book'])
            ->orderByDesc('created_at');

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->whereHas('book', fn ($q) => $q->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%"));
        }

        $reservations = $query->paginate(15)->withQueryString();

        $reservations->getCollection()->transform(function ($reservation) {
            $reservation->borrower_name = $this->reservationService->getBorrowerName($reservation);

            return $reservation;
        });

        $pendingCount = Reservation::pending()->count();
        $readyCount = Reservation::ready()->count();

        return view('reservations.index', compact('reservations', 'pendingCount', 'readyCount'));
    }

    public function create(Request $request)
    {
        if (! $this->reservationService->isEnabled()) {
            return redirect()->route('reservations.index')
                ->with('error', 'Reservations are currently disabled.');
        }

        $books = collect();
        $selectedBook = null;

        if ($bookId = $request->input('book_id')) {
            $selectedBook = Book::find($bookId);
        }

        return view('reservations.create', compact('books', 'selectedBook'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'borrower_type' => ['required', 'in:student,teacher'],
            'borrower_id' => ['required', 'integer'],
        ]);

        $book = Book::findOrFail($request->input('book_id'));

        try {
            $reservation = $this->reservationService->create(
                $book,
                $request->input('borrower_type'),
                $request->input('borrower_id'),
                auth()->user(),
            );

            $borrowerName = $this->reservationService->getBorrowerName($reservation);

            return redirect()->route('reservations.index')
                ->with('success', "Reservation for '{$book->title}' created for {$borrowerName}.");
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function cancel(Reservation $reservation)
    {
        try {
            $this->reservationService->cancel($reservation);

            return back()->with('success', 'Reservation has been cancelled.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function fulfill(Reservation $reservation)
    {
        try {
            $this->reservationService->fulfill($reservation);

            return back()->with('success', 'Reservation has been fulfilled.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function searchBook(Request $request)
    {
        $term = $request->input('q', '');

        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $books = Book::search($term)
            ->where('available_copies', 0)
            ->limit(10)
            ->get()
            ->map(fn ($book) => [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'total_copies' => $book->total_copies,
                'has_reservation' => $book->reservations()
                    ->whereIn('status', ['pending', 'ready'])->exists(),
            ]);

        return response()->json($books);
    }
}
