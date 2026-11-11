<?php
namespace Modules\AffiliationPrograms\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\AffiliationPrograms\Models\FeeHead;
use Modules\AffiliationPrograms\Models\FeeTemplate;
use Modules\AffiliationPrograms\Models\FeeTemplateHead;
use Modules\IdentityAccess\Services\AuditService;

class FeeTemplateController extends Controller
{
    public function index()
    {
        $templates = FeeTemplate::withCount('heads')
            ->withSum('heads as total_amount', 'amount')
            ->orderBy('title')
            ->paginate(20);

        return view('affiliation-programs::fees.index', ['templates' => $templates]);
    }
    public function create() { return view('affiliation-programs::fees.form', ['template' => new FeeTemplate]); }
    public function edit(FeeTemplate $feeTemplate) { return view('affiliation-programs::fees.form', ['template' => $feeTemplate]); }
    public function show(FeeTemplate $feeTemplate) {
        $feeTemplate->load('heads.feeHead');
        return view('affiliation-programs::fees.show', ['template' => $feeTemplate, 'feeHeads' => FeeHead::where('is_active', true)->orderBy('title')->get()]);
    }
    private function rules(): array { return ['title' => ['required', 'string', 'max:255'], 'remarks' => ['nullable', 'string'], 'is_active' => ['required', 'boolean']]; }
    public function store(Request $request, AuditService $audit) {
        $data = $request->validate($this->rules());
        $template = DB::transaction(function () use ($data, $audit) {
            $template = FeeTemplate::create($data);
            $audit->log('fee_template_created', 'Fee template created.', $template, ['new' => $template->toArray()]);
            return $template;
        });
        return redirect()->route('academics.fee-templates.show', $template)->with('success', 'Fee template created.');
    }
    public function update(Request $request, FeeTemplate $feeTemplate, AuditService $audit) {
        $data = $request->validate($this->rules());
        DB::transaction(function () use ($feeTemplate, $data, $audit) {
            $old = $feeTemplate->toArray(); $feeTemplate->update($data);
            $audit->log('fee_template_updated', 'Fee template updated.', $feeTemplate, ['old' => $old, 'new' => $feeTemplate->fresh()->toArray()]);
        });
        return redirect()->route('academics.fee-templates.show', $feeTemplate)->with('success', 'Fee template updated.');
    }
    public function destroy(FeeTemplate $feeTemplate, AuditService $audit) {
        if ($feeTemplate->programs()->exists()) return back()->with('error', 'This template is assigned to a program.');
        DB::transaction(function () use ($feeTemplate, $audit) {
            $audit->log('fee_template_deleted', 'Fee template deleted.', $feeTemplate, ['old' => $feeTemplate->toArray()]);
            $feeTemplate->delete();
        });
        return redirect()->route('academics.fee-templates.index')->with('success', 'Fee template deleted.');
    }
    public function storeHead(Request $request, FeeTemplate $feeTemplate, AuditService $audit) {
        $data = $this->validateHead($request, $feeTemplate);
        DB::transaction(function () use ($feeTemplate, $data, $audit) {
            $head = $feeTemplate->heads()->create($data);
            $audit->log('fee_template_head_created', 'Fee template head created.', $head, ['new' => $head->toArray()]);
        });
        return redirect()->route('academics.fee-templates.show', $feeTemplate)->with('success', 'Fee head added.');
    }
    public function updateHead(Request $request, FeeTemplate $feeTemplate, FeeTemplateHead $head, AuditService $audit) {
        abort_unless((int) $head->fee_template_id === (int) $feeTemplate->id, 404);
        $data = $this->validateHead($request, $feeTemplate, $head);
        DB::transaction(function () use ($head, $data, $audit) {
            $old = $head->toArray(); $head->update($data);
            $audit->log('fee_template_head_updated', 'Fee template head updated.', $head, ['old' => $old, 'new' => $head->fresh()->toArray()]);
        });
        return redirect()->route('academics.fee-templates.show', $feeTemplate)->with('success', 'Fee head updated.');
    }
    public function destroyHead(FeeTemplate $feeTemplate, FeeTemplateHead $head, AuditService $audit) {
        abort_unless((int) $head->fee_template_id === (int) $feeTemplate->id, 404);
        DB::transaction(function () use ($head, $audit) {
            $audit->log('fee_template_head_deleted', 'Fee template head deleted.', $head, ['old' => $head->toArray()]); $head->delete();
        });
        return redirect()->route('academics.fee-templates.show', $feeTemplate)->with('success', 'Fee head removed.');
    }
    private function validateHead(Request $request, FeeTemplate $template, ?FeeTemplateHead $head = null): array {
        return $request->validate([
            'fee_head_id' => ['required', 'integer', 'exists:fee_heads,id', Rule::unique('fee_template_heads', 'fee_head_id')->where('fee_template_id', $template->id)->ignore($head?->id)],
            'amount' => ['required', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
            'sort_order' => ['required', 'integer', 'between:-2147483648,2147483647'],
            'is_refundable' => ['required', 'boolean'], 'is_optional' => ['required', 'boolean'],
        ]);
    }
}
