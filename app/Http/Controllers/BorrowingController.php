<?php

namespace App\Http\Controllers;

use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\Setting;
use App\Models\Student;
use App\Models\User;
use App\Services\BorrowingService;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function __construct(
        private BorrowingService $borrowingService,
    ) {}

    public function index()
    {
        return view('borrowing.index');
    }

    public function searchBook(Request $request)
    {
        $term = $request->input('q', '');

        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $copies = BookCopy::with('book')
            ->available()
            ->where(function ($q) use ($term) {
                $q->where('accession_number', 'like', "%{$term}%")
                    ->orWhereHas('book', fn ($bq) => $bq->where('title', 'like', "%{$term}%")
                        ->orWhere('author', 'like', "%{$term}%"));
            })
            ->limit(10)
            ->get()
            ->map(fn ($copy) => [
                'id' => $copy->id,
                'accession_number' => $copy->accession_number,
                'title' => $copy->book->title,
                'author' => $copy->book->author,
                'copy_number' => $copy->copy_number,
                'condition' => $copy->condition,
            ]);

        return response()->json($copies);
    }

    public function searchBorrower(Request $request)
    {
        $term = $request->input('q', '');
        $type = $request->input('type', 'student');

        if (strlen($term) < 2) {
            return response()->json([]);
        }

        if ($type === 'student') {
            $results = Student::search($term)
                ->active()
                ->limit(10)
                ->get()
                ->map(fn ($s) => [
                    'id' => $s->id,
                    'type' => 'student',
                    'name' => $s->full_name,
                    'identifier' => $s->lrn,
                    'grade_level' => $s->grade_level_label,
                    'section' => $s->section,
                ]);
        } else {
            $results = User::teachers()
                ->search($term)
                ->active()
                ->limit(10)
                ->get()
                ->map(fn ($t) => [
                    'id' => $t->id,
                    'type' => 'teacher',
                    'name' => $t->name,
                    'identifier' => $t->employee_id,
                    'grade_level' => $t->grade_level_label,
                    'section' => null,
                ]);
        }

        return response()->json($results);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'book_copy_id' => ['required', 'exists:book_copies,id'],
            'borrower_type' => ['required', 'in:student,teacher'],
            'borrower_id' => ['required', 'integer'],
            'loan_type' => ['required', 'in:personal,classroom'],
        ]);

        $copy = BookCopy::findOrFail($request->input('book_copy_id'));

        try {
            $borrowing = $this->borrowingService->checkout(
                $copy,
                $request->input('borrower_type'),
                $request->input('borrower_id'),
                $request->input('loan_type'),
                auth()->user(),
            );

            $borrowerName = $this->borrowingService->getBorrowerName($borrowing);
            $bookTitle = $copy->book->title;

            return redirect()->route('borrowing.index')
                ->with('success', "'{$bookTitle}' checked out to {$borrowerName}. Due: {$borrowing->due_date->format('F d, Y')}");
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->returned_at) {
            return back()->with('error', 'This book has already been returned.');
        }

        $borrowing = $this->borrowingService->returnBook($borrowing, auth()->user());

        $borrowerName = $this->borrowingService->getBorrowerName($borrowing);
        $bookTitle = $borrowing->bookCopy->book->title;
        $message = "'{$bookTitle}' returned by {$borrowerName}.";

        if ($borrowing->overdue_days > 0) {
            $message .= " Overdue by {$borrowing->overdue_days} day(s).";
            if ($borrowing->fine_amount > 0) {
                $message .= ' Fine: ₱'.number_format($borrowing->fine_amount, 2);
            }
        }

        return back()->with('success', $message);
    }

    public function active(Request $request)
    {
        $query = Borrowing::with(['bookCopy.book'])
            ->active()
            ->orderBy('due_date');

        if ($borrowerType = $request->input('borrower_type')) {
            $query->where('borrower_type', $borrowerType);
        }

        if ($request->input('filter') === 'overdue') {
            $query->where('due_date', '<', now()->toDateString());
        } elseif ($request->input('filter') === 'due_today') {
            $query->whereDate('due_date', now()->toDateString());
        } elseif ($request->input('filter') === 'due_soon') {
            $query->whereBetween('due_date', [now()->toDateString(), now()->addDays(2)->toDateString()]);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('bookCopy', fn ($bq) => $bq->where('accession_number', 'like', "%{$search}%")
                    ->orWhereHas('book', fn ($bbq) => $bbq->where('title', 'like', "%{$search}%")));
            });
        }

        $borrowings = $query->paginate(15)->withQueryString();

        // Eagerly resolve borrower names
        $borrowings->getCollection()->transform(function ($borrowing) {
            $borrowing->borrower_name = $this->borrowingService->getBorrowerName($borrowing);

            return $borrowing;
        });

        return view('borrowing.active', compact('borrowings'));
    }

    public function history(Request $request)
    {
        $query = Borrowing::with(['bookCopy.book'])
            ->orderByDesc('created_at');

        if ($borrowerType = $request->input('borrower_type')) {
            $query->where('borrower_type', $borrowerType);
        }

        if ($request->input('filter') === 'returned') {
            $query->returned();
        } elseif ($request->input('filter') === 'active') {
            $query->active();
        } elseif ($request->input('filter') === 'overdue') {
            $query->overdue();
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('bookCopy', fn ($bq) => $bq->where('accession_number', 'like', "%{$search}%")
                    ->orWhereHas('book', fn ($bbq) => $bbq->where('title', 'like', "%{$search}%")));
            });
        }

        $borrowings = $query->paginate(15)->withQueryString();

        $borrowings->getCollection()->transform(function ($borrowing) {
            $borrowing->borrower_name = $this->borrowingService->getBorrowerName($borrowing);

            return $borrowing;
        });

        return view('borrowing.history', compact('borrowings'));
    }

    public function overdue(Request $request)
    {
        $query = Borrowing::with(['bookCopy.book'])
            ->active()
            ->where('due_date', '<', now()->toDateString());

        if ($borrowerType = $request->input('borrower_type')) {
            $query->where('borrower_type', $borrowerType);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('bookCopy', fn ($bq) => $bq->where('accession_number', 'like', "%{$search}%")
                    ->orWhereHas('book', fn ($bbq) => $bbq->where('title', 'like', "%{$search}%")));
            });
        }

        $sort = $request->input('sort', 'days_desc');
        if ($sort === 'days_asc') {
            $query->orderByDesc('due_date');
        } elseif ($sort === 'due_date') {
            $query->orderBy('due_date');
        } else {
            $query->orderBy('due_date');
        }

        $borrowings = $query->paginate(15)->withQueryString();

        $borrowings->getCollection()->transform(function ($borrowing) {
            $borrowing->borrower_name = $this->borrowingService->getBorrowerName($borrowing);

            return $borrowing;
        });

        $fineEnabled = Setting::get('fine_enabled', true);
        $finePerDay = Setting::get('fine_per_day', 5.00);

        return view('borrowing.overdue', compact('borrowings', 'fineEnabled', 'finePerDay'));
    }

    public function overdueNotice(Borrowing $borrowing)
    {
        if ($borrowing->borrower_type !== 'student') {
            return back()->with('error', 'Overdue notices can only be generated for students.');
        }

        $student = Student::findOrFail($borrowing->borrower_id);

        $overdueBooks = Borrowing::with(['bookCopy.book'])
            ->where('borrower_type', 'student')
            ->where('borrower_id', $student->id)
            ->active()
            ->where('due_date', '<', now()->toDateString())
            ->get();

        $fineEnabled = Setting::get('fine_enabled', true);
        $finePerDay = Setting::get('fine_per_day', 5.00);

        $schoolName = Setting::get('school_name', 'My Elementary School');
        $schoolId = Setting::get('school_id', '');
        $schoolAddress = Setting::get('school_address', '');

        return view('print.overdue-notice', compact('student', 'overdueBooks', 'fineEnabled', 'finePerDay', 'schoolName', 'schoolId', 'schoolAddress'));
    }

    public function myBorrowings()
    {
        $teacher = auth()->user();

        $borrowings = Borrowing::with(['bookCopy.book'])
            ->where('borrower_type', 'teacher')
            ->where('borrower_id', $teacher->id)
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('borrowing.my-borrowings', compact('borrowings'));
    }
}
