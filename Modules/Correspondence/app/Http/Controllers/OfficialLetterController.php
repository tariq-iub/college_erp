<?php
namespace Modules\Correspondence\Http\Controllers;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Modules\Correspondence\Mail\OfficialLetterMail;
use Modules\Correspondence\Models\OfficialLetter;
use Modules\Correspondence\Models\OfficialLetterAttachment;
use Modules\Correspondence\Services\LetterTemplateService;

class OfficialLetterController extends Controller
{
    private const CATEGORIES = ['official_letter', 'notice', 'circular', 'memo', 'noc', 'affiliation', 'other'];

    public function index(Request $request)
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255'], 'category' => ['nullable', Rule::in(self::CATEGORIES)], 'status' => ['nullable', Rule::in(['draft', 'finalized', 'sent'])], 'date_from' => ['nullable', 'date'], 'date_to' => ['nullable', 'date', ...($request->filled('date_from') ? ['after_or_equal:date_from'] : [])]]);
        $letters = OfficialLetter::with('creator')->when($request->boolean('show_deleted'), fn ($q) => $q->withTrashed())
            ->when($filters['search'] ?? null, fn ($q, $v) => $q->where(fn ($q) => $q->where('reference_number', 'like', "%$v%")->orWhere('subject', 'like', "%$v%")->orWhere('to_name', 'like', "%$v%")->orWhere('from_name', 'like', "%$v%")))
            ->when($filters['category'] ?? null, fn ($q, $v) => $q->where('category', $v))->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['date_from'] ?? null, fn ($q, $v) => $q->whereDate('letter_date', '>=', $v))->when($filters['date_to'] ?? null, fn ($q, $v) => $q->whereDate('letter_date', '<=', $v))
            ->orderByDesc('letter_date')->orderByDesc('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        return view('correspondence::index', ['letters' => $letters, 'categories' => self::CATEGORIES]);
    }
    public function create() { return view('correspondence::form', ['letter' => new OfficialLetter(['letter_date' => today(), 'category' => 'official_letter', 'status' => 'draft']), 'categories' => self::CATEGORIES, 'suggestedReference' => $this->suggestedNumber((int) today()->year)]); }
    public function attach() { return view('correspondence::form', ['letter' => new OfficialLetter(['letter_date' => today(), 'category' => 'official_letter', 'status' => 'draft', 'source_type' => 'attached']), 'categories' => self::CATEGORIES, 'suggestedReference' => $this->suggestedNumber((int) today()->year)]); }
    public function edit(OfficialLetter $letter) { $letter->load(['enclosures', 'attachedLetter']); return view('correspondence::form', ['letter' => $letter, 'categories' => self::CATEGORIES]); }

    public function store(Request $request, LetterTemplateService $templates)
    {
        $data = $this->validated($request); $this->prepareContent($data, $templates);
        $files = []; try {
            $letter = DB::transaction(function () use ($request, $data, &$files) {
                $data['reference_number'] = filled($data['reference_number'] ?? null) ? $data['reference_number'] : $this->nextNumber($data['letter_date']);
                $data['created_by'] = $request->user()->id; $data['updated_by'] = $request->user()->id;
                $letter = OfficialLetter::create($data); $this->storeAttachments($request, $letter, $files); $this->storeAttachedLetter($request, $letter, $files); return $letter;
            });
        } catch (\Throwable $e) { foreach ($files as $path) Storage::disk('local')->delete($path); $this->throwReferenceConflict($e); }
        return redirect()->route($request->input('action') === 'preview' ? 'official-correspondence.preview' : 'official-correspondence.index', $request->input('action') === 'preview' ? [$letter] : [])->with('success', 'Official letter saved.');
    }
    public function update(Request $request, OfficialLetter $letter, LetterTemplateService $templates)
    {
        $data = $this->validated($request, $letter); $this->prepareContent($data, $templates);
        $data['reference_number'] = $data['reference_number'] ?? $letter->reference_number; $data['updated_by'] = $request->user()->id;
        $files = []; try { DB::transaction(function () use ($request, $letter, $data, &$files) { $letter->update($data); $this->storeAttachments($request, $letter, $files); $this->storeAttachedLetter($request, $letter, $files); }); }
        catch (\Throwable $e) { foreach ($files as $path) Storage::disk('local')->delete($path); $this->throwReferenceConflict($e); }
        return redirect()->route($request->input('action') === 'preview' ? 'official-correspondence.preview' : 'official-correspondence.index', $request->input('action') === 'preview' ? [$letter] : [])->with('success', 'Official letter updated.');
    }
    public function destroy(OfficialLetter $letter) { $letter->delete(); return redirect()->route('official-correspondence.index')->with('success', 'Official letter deleted.'); }
    public function restore(int $id) { OfficialLetter::onlyTrashed()->findOrFail($id)->restore(); return back()->with('success', 'Official letter restored.'); }
    public function preview(OfficialLetter $letter) { $letter->load(['enclosures', 'attachedLetter', 'logs.sender', 'creator']); return view('correspondence::preview', compact('letter')); }

    public function print(Request $request, OfficialLetter $letter, LetterTemplateService $templates)
    {
        if ($letter->source_type === 'attached') {
            $letter->load('attachedLetter');
            if ($letter->attachedLetter?->mime_type === 'application/pdf') return redirect()->route('official-correspondence.file', $letter);
            return view('correspondence::attached-print', ['letter' => $letter, 'embedded' => $request->boolean('embedded')]);
        }
        $letter->load('attachments'); $html = $templates->render($letter);
        $script = 'window.print()';
        if (! $request->boolean('embedded')) $html = str_replace('</body>', '<script>'.$script.'</script></body>', $html);
        return response($html)->header('Content-Security-Policy', "default-src 'none'; style-src 'unsafe-inline'; img-src data:; script-src 'sha256-".base64_encode(hash('sha256', $script, true))."'; base-uri 'none'; form-action 'none'; frame-ancestors 'self'");
    }
    public function pdf(OfficialLetter $letter, LetterTemplateService $templates)
    {
        if ($letter->source_type === 'attached') return $this->file($letter, true);
        $letter->load('attachments'); return response()->streamDownload(fn () => print($this->pdfBytes($letter, $templates)), 'Letter-'.(Str::slug($letter->reference_number) ?: $letter->id).'.pdf', ['Content-Type' => 'application/pdf']);
    }
    public function sendForm(OfficialLetter $letter) { $letter->load(['enclosures', 'attachedLetter']); return view('correspondence::send', compact('letter')); }
    public function send(Request $request, OfficialLetter $letter, LetterTemplateService $templates)
    {
        $data = $request->validate(['to_email' => ['required', 'email', 'max:255'], 'cc_emails' => ['nullable', 'string', 'max:2000'], 'email_subject' => ['required', 'string', 'max:255'], 'email_body' => ['required', 'string', 'max:10000'], 'include_pdf' => ['nullable', 'boolean'], 'include_attachments' => ['nullable', 'boolean']]);
        $cc = array_values(array_filter(array_map('trim', explode(',', $data['cc_emails'] ?? ''))));
        if (count($cc) > 20 || Validator::make(['emails' => $cc], ['emails.*' => ['email', 'max:255']])->fails()) throw ValidationException::withMessages(['cc_emails' => 'Enter up to 20 valid comma-separated email addresses.']);
        $letter->load(['enclosures', 'attachedLetter']);
        $log = $letter->logs()->create(['sent_by' => $request->user()->id, 'recipient_email' => $data['to_email'], 'cc_emails' => implode(', ', $cc) ?: null, 'email_subject' => $data['email_subject'], 'email_body' => $data['email_body'], 'included_attachments' => $request->boolean('include_attachments'), 'status' => 'failed', 'error_message' => 'Dispatch was not completed.', 'sent_at' => now()]);
        try {
            $pdf = $letter->source_type === 'created' && $request->boolean('include_pdf') ? $this->pdfBytes($letter, $templates) : null;
            Mail::to($data['to_email'])->cc($cc)->send(new OfficialLetterMail($letter, $data['email_body'], $data['email_subject'], $pdf, $request->boolean('include_attachments')));
        } catch (\Throwable $e) {
            $log->update(['status' => 'failed', 'error_message' => 'Dispatch failed ('.class_basename($e).').']);
            report($e);
            return back()->withInput()->with('error', 'The email could not be sent. Check the mail configuration and try again.');
        }
        try {
            DB::transaction(function () use ($log, $letter, $request) { $log->update(['status' => 'sent', 'error_message' => null, 'sent_at' => now()]); $letter->update(['status' => 'sent', 'last_sent_at' => now(), 'updated_by' => $request->user()->id]); });
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('official-correspondence.preview', $letter)->with('error', 'The email was accepted for delivery, but its status could not be recorded. Check before sending again.');
        }
        return redirect()->route('official-correspondence.preview', $letter)->with('success', 'Email accepted for delivery.');
    }
    public function attachment(OfficialLetter $letter, OfficialLetterAttachment $attachment)
    {
        abort_unless($attachment->official_letter_id === $letter->id && Storage::disk('local')->exists($attachment->path), 404);
        return Storage::disk('local')->download($attachment->path, $attachment->original_name, ['Content-Type' => $attachment->mime_type, 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store']);
    }
    public function file(OfficialLetter $letter, bool $download = false)
    {
        abort_unless($letter->source_type === 'attached', 404);
        $file = $letter->attachedLetter;
        abort_unless($file && Storage::disk('local')->exists($file->path), 404);
        $headers = ['Content-Type' => $file->mime_type, 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store', 'Content-Security-Policy' => "default-src 'none'; sandbox"];
        return $download ? Storage::disk('local')->download($file->path, $file->original_name, $headers) : Storage::disk('local')->response($file->path, $file->original_name, $headers, 'inline');
    }

    private function validated(Request $request, ?OfficialLetter $letter = null): array
    {
        $request->mergeIfMissing(['source_type' => $letter?->source_type ?: 'created']);
        $data = $request->validate([
            'reference_number' => ['nullable', 'string', 'max:255', Rule::unique('official_letters', 'reference_number')->ignore($letter?->id)],
            'letter_date' => ['required', 'date'], 'category' => ['required', Rule::in(self::CATEGORIES)], 'status' => ['required', Rule::in($letter?->status === 'sent' ? ['draft', 'finalized', 'sent'] : ['draft', 'finalized'])],
            'to_name' => ['required', 'string', 'max:255'], 'to_designation' => ['nullable', 'string', 'max:255'], 'to_organization' => ['nullable', 'string', 'max:255'], 'to_address' => ['nullable', 'string', 'max:5000'], 'to_email' => ['nullable', 'email', 'max:255'],
            'from_name' => ['required', 'string', 'max:255'], 'from_designation' => ['nullable', 'string', 'max:255'], 'from_department' => ['nullable', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'], 'content' => [$letter?->source_type === 'attached' || $request->input('source_type') === 'attached' ? 'nullable' : 'required', 'string', 'max:100000'], 'cc' => ['nullable', 'string', 'max:5000'], 'remarks' => ['nullable', 'string', 'max:5000'],
            'source_type' => ['required', Rule::in($letter ? [$letter->source_type] : ['created', 'attached'])],
            'attached_letter' => [$request->input('source_type') === 'attached' && ! ($letter?->attachedLetter) ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'attachments' => ['nullable', 'array', 'max:10'], 'attachments.*' => ['file', 'mimes:pdf,jpg,jpeg,png,webp,docx', 'max:5120'],
        ]);
        unset($data['attachments'], $data['attached_letter']); return $data;
    }
    private function storeAttachments(Request $request, OfficialLetter $letter, array &$files): void
    {
        foreach ($request->file('attachments', []) as $file) {
            $path = $file->store('official-letters', 'local'); if ($path === false) throw new \RuntimeException('Unable to store attachment.');
            $files[] = $path; $letter->attachments()->create(['kind' => 'enclosure', 'path' => $path, 'original_name' => basename(str_replace('\\', '/', $file->getClientOriginalName())), 'mime_type' => $file->getMimeType() ?: 'application/octet-stream']);
        }
    }
    private function storeAttachedLetter(Request $request, OfficialLetter $letter, array &$files): void
    {
        if (! $request->hasFile('attached_letter')) return;
        $file = $request->file('attached_letter');
        $path = $file->store('official-letters', 'local');
        if ($path === false) throw new \RuntimeException('Unable to store attached letter.');
        $files[] = $path;
        $old = $letter->attachedLetter;
        $letter->attachments()->create(['kind' => 'attached_letter', 'path' => $path, 'original_name' => basename(str_replace('\\', '/', $file->getClientOriginalName())), 'mime_type' => $file->getMimeType() ?: 'application/octet-stream']);
        if ($old) { $old->delete(); DB::afterCommit(fn () => Storage::disk('local')->delete($old->path)); }
        $letter->unsetRelation('attachedLetter');
    }
    private function prepareContent(array &$data, LetterTemplateService $templates): void
    {
        if ($data['source_type'] === 'attached') { $data['content'] = null; return; }
        $data['content'] = $templates->sanitizeBody($data['content']);
        if (trim(strip_tags($data['content'])) === '') throw ValidationException::withMessages(['content' => 'The content must contain readable text.']);
    }
    private function nextNumber(string $date): string
    {
        $year = (int) \Illuminate\Support\Carbon::parse($date)->year; DB::table('official_letter_sequences')->insertOrIgnore(['year' => $year, 'next_number' => 1]);
        $next = (int) DB::table('official_letter_sequences')->where('year', $year)->lockForUpdate()->value('next_number');
        $prefix = trim((string) setting('letter_ref_prefix', 'INST/CORR'), '/');
        do { $reference = $prefix.'/'.$year.'/'.str_pad((string) $next++, 4, '0', STR_PAD_LEFT); } while (OfficialLetter::withTrashed()->where('reference_number', $reference)->exists());
        DB::table('official_letter_sequences')->where('year', $year)->update(['next_number' => $next]); return $reference;
    }
    private function suggestedNumber(int $year): string
    {
        $next = (int) (DB::table('official_letter_sequences')->where('year', $year)->value('next_number') ?? 1);
        $prefix = trim((string) setting('letter_ref_prefix', 'INST/CORR'), '/');
        do { $reference = $prefix.'/'.$year.'/'.str_pad((string) $next++, 4, '0', STR_PAD_LEFT); } while (OfficialLetter::withTrashed()->where('reference_number', $reference)->exists());
        return $reference;
    }
    private function pdfBytes(OfficialLetter $letter, LetterTemplateService $templates): string
    {
        return Pdf::loadHTML($templates->render($letter, true))->setOption(['isRemoteEnabled' => false, 'isPhpEnabled' => false, 'isJavascriptEnabled' => false])->setPaper('a4')->output();
    }
    private function throwReferenceConflict(\Throwable $exception): never
    {
        if ($exception instanceof \Illuminate\Database\UniqueConstraintViolationException && str_contains($exception->getMessage(), 'reference_number')) {
            throw ValidationException::withMessages(['reference_number' => 'This reference number is already in use.']);
        }
        throw $exception;
    }
}
