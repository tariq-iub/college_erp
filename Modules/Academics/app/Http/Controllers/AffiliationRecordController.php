<?php

namespace Modules\Academics\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Modules\Academics\Http\Requests\AffiliationRecordRequest;
use Modules\Academics\Models\AffiliationRecord;
use Modules\Academics\Models\SessionProgram;
use Modules\IdentityAccess\Services\AuditService;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class AffiliationRecordController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function create(SessionProgram $sessionProgram): View
    {
        $record = new AffiliationRecord(['type' => $sessionProgram->affiliationRecords()->exists() ? 'renewal' : 'initial', 'status' => 'applied']);

        return $this->form($sessionProgram, $record);
    }

    public function edit(SessionProgram $sessionProgram, int $affiliation): View
    {
        return $this->form($sessionProgram, $sessionProgram->affiliationRecords()->findOrFail($affiliation));
    }

    private function form(SessionProgram $sessionProgram, AffiliationRecord $record): View
    {
        $sessionProgram->load(['academicSession' => fn ($query) => $query->withTrashed(), 'program', 'university']);

        return view('academics::affiliation-records.form', compact('sessionProgram', 'record'));
    }

    public function store(AffiliationRecordRequest $request, SessionProgram $sessionProgram): RedirectResponse
    {
        $record = $sessionProgram->affiliationRecords()->make(['created_by' => $request->user()->id]);

        return $this->save($request, $sessionProgram, $record, 'created');
    }

    public function update(AffiliationRecordRequest $request, SessionProgram $sessionProgram, int $affiliation): RedirectResponse
    {
        return $this->save($request, $sessionProgram, $sessionProgram->affiliationRecords()->findOrFail($affiliation), 'updated');
    }

    private function save(AffiliationRecordRequest $request, SessionProgram $sessionProgram, AffiliationRecord $record, string $event): RedirectResponse
    {
        $letter = null;
        try {
            DB::transaction(function () use ($request, $record, $event, &$letter) {
                $record->fill(Arr::except($request->validated(), 'letter'))->save();
                if ($request->hasFile('letter')) $letter = $record->addMedia($request->file('letter'));
                $this->audit->log("affiliation.{$event}", "Affiliation record {$event}.", $record, $record->only(['session_program_id', 'type', 'status', 'reference_number']));
            });
        } catch (Throwable $exception) {
            $letter?->deleteFile();
            throw $exception;
        }

        return $this->back($sessionProgram, "Affiliation record {$event} successfully.");
    }

    public function destroy(SessionProgram $sessionProgram, int $affiliation): RedirectResponse
    {
        $record = $sessionProgram->affiliationRecords()->findOrFail($affiliation);
        $record->delete();
        $this->audit->log('affiliation.deleted', 'Affiliation record deleted.', $record);

        return $this->back($sessionProgram, 'Affiliation record deleted successfully.');
    }

    public function restore(SessionProgram $sessionProgram, int $affiliation): RedirectResponse
    {
        $record = $sessionProgram->affiliationRecords()->onlyTrashed()->findOrFail($affiliation);
        $record->restore();
        $this->audit->log('affiliation.restored', 'Affiliation record restored.', $record);

        return $this->back($sessionProgram, 'Affiliation record restored successfully.');
    }

    public function letter(int $affiliation, int $media): StreamedResponse
    {
        return AffiliationRecord::withTrashed()->findOrFail($affiliation)->media()->findOrFail($media)->inlineResponse();
    }

    private function back(SessionProgram $sessionProgram, string $message): RedirectResponse
    {
        return redirect()->route('session-programs.show', $sessionProgram)->with('success', $message);
    }
}
