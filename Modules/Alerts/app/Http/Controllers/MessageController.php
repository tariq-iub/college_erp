<?php

namespace Modules\Alerts\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Alerts\Models\AlertBatch;
use Modules\Alerts\Models\AlertMessage;
use Modules\Alerts\Models\AlertSettings;
use Modules\Alerts\Models\AlertTemplate;
use Modules\Alerts\Services\AlertService;
use Modules\Examinations\Contracts\ResultFigures;

class MessageController extends Controller
{
    private const MAX_RECIPIENTS = 300;

    public function __construct(private AlertService $alerts) {}

    public function index(Request $request): View
    {
        $filters = $request->validate(['kind' => ['nullable', Rule::in(array_keys(AlertTemplate::KINDS))]]);
        $count = fn (string ...$statuses) => fn ($query) => $query->whereIn('status', $statuses);

        return view('alerts::messages.index', ['filters' => $filters, 'batches' => AlertBatch::with('creator')->withCount(['messages', 'messages as sent_count' => $count('sent'), 'messages as pending_count' => $count('pending'), 'messages as failed_count' => $count('failed', 'unknown', 'sending')])
            ->when($filters['kind'] ?? null, fn ($query, $kind) => $query->where('kind', $kind))->latest('id')->paginate((int) setting('rows_per_page', 15))->withQueryString()]);
    }

    public function create(Request $request, ProgramCatalog $programs, ResultFigures $results, string $kind): View
    {
        $shown = $request->has('channel');
        $filters = $shown ? $this->filters($request, $kind) : ['channel' => 'sms', 'contact' => 'student'];
        $people = $shown ? $this->alerts->recipients($kind, $filters, $filters['contact']) : collect();
        $usable = $people->whereNotNull('phone');

        return view('alerts::messages.create', [
            'kind' => $kind, 'filters' => $filters, 'shown' => $shown, 'people' => $usable->take(self::MAX_RECIPIENTS), 'left' => max(0, $usable->count() - self::MAX_RECIPIENTS), 'unreachable' => $people->whereNull('phone'),
            'last' => $this->alerts->lastSent($kind, $people->keys()->all()), 'template' => AlertTemplate::where('kind', $kind)->firstOrFail(), 'driver' => AlertSettings::current()->driver($filters['channel']),
            'programs' => $programs->offerings(), 'exams' => $kind === 'results' ? array_slice($results->published(), 0, 100) : [],
        ]);
    }

    public function store(Request $request, string $kind): RedirectResponse
    {
        $filters = $this->filters($request, $kind);
        $ids = $request->validate(['students' => ['required', 'array', 'max:'.self::MAX_RECIPIENTS], 'students.*' => ['required', 'integer']], ['students.required' => 'Select at least one student.'])['students'];
        $batch = $this->alerts->prepare($kind, $filters, $filters['channel'], $filters['contact'], array_map(intval(...), $ids), $request->user()->id);

        return redirect()->route('alerts.messages.show', $batch)->with('success', 'Messages prepared. Check them, then send them.');
    }

    public function show(int $batch): View
    {
        $batch = AlertBatch::with('creator')->findOrFail($batch);

        return view('alerts::messages.show', [
            'batch' => $batch, 'messages' => $batch->messages()->orderBy('id')->paginate((int) setting('rows_per_page', 15)), 'counts' => $batch->messages()->toBase()->groupBy('status')->selectRaw('status, COUNT(*) AS total')->pluck('total', 'status'),
            'driver' => AlertSettings::current()->driver($batch->channel),
        ]);
    }

    public function send(int $batch): RedirectResponse
    {
        set_time_limit(300);
        $counts = $this->alerts->send(AlertBatch::findOrFail($batch));
        if ($counts === []) return back()->with('error', 'There is nothing left to send.');
        $response = back();
        if ($sent = $counts['sent'] ?? 0) $response->with('success', $sent.' '.Str::plural('message', $sent).' accepted by the provider.');
        elseif ($tested = $counts['tested'] ?? 0) $response->with('success', 'Test mode: '.$tested.' '.Str::plural('message', $tested).' checked. Nothing was sent.');
        if ($failed = ($counts['failed'] ?? 0) + ($counts['unknown'] ?? 0)) $response->with('error', $failed.' '.Str::plural('message', $failed).' had a problem. See the list below.');

        return $response;
    }

    public function retry(int $batch): RedirectResponse
    {
        $count = $this->alerts->retry(AlertBatch::findOrFail($batch));

        return back()->with('success', $count.' '.Str::plural('message', $count).' ready to send again.');
    }

    public function destroy(int $batch): RedirectResponse
    {
        $batch = AlertBatch::findOrFail($batch);
        abort_if($batch->messages()->where('status', '!=', 'pending')->exists(), 422, 'Messages from this list were already sent.');
        AlertMessage::where('batch_id', $batch->id)->delete();
        $batch->delete();

        return redirect()->route('alerts.messages.index')->with('success', 'Prepared messages deleted.');
    }

    private function filters(Request $request, string $kind): array
    {
        return $request->validate([
            'channel' => ['required', Rule::in(array_keys(AlertBatch::CHANNELS))], 'contact' => ['required', Rule::in(array_keys(AlertBatch::CONTACTS))],
            'program_id' => [$kind === 'attendance' ? 'required' : 'nullable', 'integer'], 'minimum' => ['nullable', 'integer', 'min:1'],
            'below' => [$kind === 'attendance' ? 'required' : 'nullable', 'integer', 'between:1,100'], 'exam_id' => [$kind === 'results' ? 'required' : 'nullable', 'integer'],
        ]);
    }
}
