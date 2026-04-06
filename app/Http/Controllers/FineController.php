<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use App\Services\BorrowingService;
use App\Services\FineCalculatorService;
use Illuminate\Http\Request;

class FineController extends Controller
{
    public function __construct(
        private FineCalculatorService $fineCalculator,
        private BorrowingService $borrowingService,
    ) {}

    public function index(Request $request)
    {
        $query = Fine::with(['borrowing.bookCopy.book'])
            ->orderByDesc('created_at');

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->whereHas('borrowing', function ($q) use ($search) {
                $q->whereHas('bookCopy', fn ($bq) => $bq->where('accession_number', 'like', "%{$search}%")
                    ->orWhereHas('book', fn ($bbq) => $bbq->where('title', 'like', "%{$search}%")));
            });
        }

        $fines = $query->paginate(15)->withQueryString();

        $fines->getCollection()->transform(function ($fine) {
            $fine->borrower_name = $this->borrowingService->getBorrowerName($fine->borrowing);

            return $fine;
        });

        $pendingTotal = Fine::pending()->sum('amount');
        $pendingPaid = Fine::pending()->sum('amount_paid');
        $collectedTotal = Fine::where('status', 'paid')->sum('amount');
        $waivedTotal = Fine::where('status', 'waived')->sum('amount');

        return view('fines.index', compact('fines', 'pendingTotal', 'pendingPaid', 'collectedTotal', 'waivedTotal'));
    }

    public function pay(Request $request, Fine $fine)
    {
        $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:'.((float) $fine->amount - (float) $fine->amount_paid)],
        ]);

        $this->fineCalculator->recordPayment(
            $fine,
            (float) $request->input('amount'),
            auth()->id(),
        );

        return back()->with('success', 'Payment of ₱'.number_format($request->input('amount'), 2).' recorded successfully.');
    }

    public function waive(Fine $fine)
    {
        $this->fineCalculator->waiveFine($fine);

        return back()->with('success', 'Fine has been waived.');
    }
}
