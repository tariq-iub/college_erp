<?php

namespace Modules\Scholarships\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Modules\Scholarships\Services\ScholarshipService;

/** Puts scholarships on the student ledgers. */
class PostingController extends Controller
{
    private const MAX_ROWS = 300;

    public function __construct(private ScholarshipService $scholarships) {}

    public function index(): View
    {
        $due = $this->scholarships->due();

        return view('scholarships::posting.index', ['rows' => $due->take(self::MAX_ROWS), 'left' => max(0, $due->count() - self::MAX_ROWS)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $rows = $request->validate(['rows' => ['required', 'array', 'max:'.self::MAX_ROWS], 'rows.*' => ['required', 'integer', 'min:1']], ['rows.required' => 'Select at least one student.'])['rows'];
        set_time_limit(300);
        $posted = 0;
        $failed = [];
        // Each semester is committed separately, so one problem does not undo the others.
        foreach ($rows as $key => $amount) {
            if (! preg_match('/^(\d{1,18})-(\d{1,2})$/', (string) $key, $match)) abort(422);
            try {
                $this->scholarships->post((int) $match[1], (int) $match[2], (int) $amount, $request->user()->id);
                $posted++;
            } catch (ValidationException $exception) {
                $failed[] = $exception->getMessage();
            }
        }
        $response = back();
        if ($posted) $response->with('success', $posted.' '.Str::plural('scholarship', $posted).' posted to the ledger.');
        if ($failed) $response->with('error', count($failed).' skipped. '.implode(' ', array_slice(array_unique($failed), 0, 5)));

        return $response;
    }

    public function reverse(Request $request, int $posting): RedirectResponse
    {
        $this->scholarships->reverse($posting, $request->validate(['reason' => ['required', 'string', 'max:255']])['reason'], $request->user()->id);

        return back()->with('success', 'Scholarship posting reversed.');
    }
}
