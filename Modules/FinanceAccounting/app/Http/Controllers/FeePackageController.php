<?php

namespace Modules\FinanceAccounting\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Academics\Models\SessionProgram;
use Modules\DataLibrary\Models\FeeTemplate;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Models\StudentFeePackage;

class FeePackageController extends Controller
{
    public function index(Request $request)
    {
        $query = ProgramEnrollment::with([
            'student.media',
            'sessionProgram.academicSession',
            'sessionProgram.program',
            'sessionProgram.university',
            'feePackage',
        ])->whereHas('feePackage');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('registration_no', 'like', "%{$search}%")
                    ->orWhere('roll_no', 'like', "%{$search}%")
                    ->orWhere('college_roll_number', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($sq) use ($search) {
                        $sq->whereNameMatches($search);
                    });
            });
        }

        if ($request->filled('session_program_id')) {
            $query->where('session_program_id', $request->session_program_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $enrollments = $query->latest()->paginate(15)->withQueryString();
        $sessionPrograms = SessionProgram::with(['academicSession', 'program', 'university'])
            ->where('is_active', true)
            ->get();

        return view('financeaccounting::enrollments.index', compact('enrollments', 'sessionPrograms'));
    }

    public function create()
    {
        $registrations = ProgramEnrollment::with(['student.media', 'sessionProgram.program', 'sessionProgram.academicSession'])->whereDoesntHave('feePackage', fn ($q) => $q->withTrashed())->orderBy('id')->get();
        return view('financeaccounting::enrollments.create', compact('registrations'));
    }
    public function getProgramFeeTemplate(SessionProgram $sessionProgram): JsonResponse
    {
        $sessionProgram->load('program');
        $feeTemplateId = $sessionProgram->program?->fee_template_id;

        if (! $feeTemplateId) {
            return response()->json([
                'has_template' => false,
                'message'      => 'No fee template is attached to this program.',
                'heads'        => [],
            ]);
        }

        $template = FeeTemplate::with(['heads.feeHead'])->find($feeTemplateId);

        if (! $template) {
            return response()->json([
                'has_template' => false,
                'message'      => 'Attached fee template was not found.',
                'heads'        => [],
            ]);
        }

        return response()->json([
            'has_template'   => true,
            'template_id'    => $template->id,
            'template_title' => $template->title,
            'heads'          => $template->heads->map(fn ($head) => [
                'fee_head_id'   => $head->fee_head_id,
                'title'         => $head->feeHead?->title ?? 'Fee Head',
                'amount'        => (float) $head->amount,
                'is_refundable' => $head->is_refundable,
                'is_optional'   => $head->is_optional,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'enrollment_id' => ['required', 'exists:program_enrollments,id'],
            'fee_template_id' => ['nullable', 'exists:fee_templates,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.fee_head_id' => ['required', 'exists:fee_heads,id'],
            'items.*.amount' => ['required', 'numeric', 'min:0'],
            'items.*.discount' => ['nullable', 'numeric', 'min:0'],
        ], ['items.required' => 'At least one fee head is required to create the student fee package.']);
        $enrollment = DB::transaction(function () use ($validated) {
            $enrollment = ProgramEnrollment::whereKey($validated['enrollment_id'])->lockForUpdate()->firstOrFail();
            if (StudentFeePackage::withTrashed()->where('program_enrollment_id', $enrollment->id)->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages(['enrollment_id' => 'A fee package is already assigned to this registration.']);
            }
            $grossTotal = 0; $discountTotal = 0; $items = [];
            foreach ($validated['items'] as $item) {
                $amount = (float) $item['amount']; $discount = min($amount, (float) ($item['discount'] ?? 0));
                $grossTotal += $amount; $discountTotal += $discount;
                $items[] = ['fee_head_id' => $item['fee_head_id'], 'amount' => $amount, 'discount' => $discount, 'net_amount' => $amount - $discount];
            }
            $package = StudentFeePackage::create(['program_enrollment_id' => $enrollment->id, 'fee_template_id' => $validated['fee_template_id'] ?? null, 'gross_amount' => $grossTotal, 'discount_amount' => $discountTotal, 'net_amount' => $grossTotal - $discountTotal, 'paid_amount' => 0, 'status' => $grossTotal - $discountTotal <= 0 ? 'paid' : 'unpaid']);
            $package->items()->createMany($items);
            return $enrollment;
        });
        return redirect()->route('enrollments.show', $enrollment)->with('success', 'Fee package assigned successfully.');
    }
    public function show(ProgramEnrollment $enrollment)
    {
        $enrollment->load([
            'student',
            'sessionProgram.academicSession',
            'sessionProgram.program',
            'sessionProgram.university',
            'feePackage.feeTemplate',
            'feePackage.items.feeHead',
            'feePackage.installments',
            'challans.items',
            'payments.challan',
        ]);

        return view('financeaccounting::enrollments.show', compact('enrollment'));
    }

    public function edit(ProgramEnrollment $enrollment)
    {
        $enrollment->load(['student', 'sessionProgram.program', 'feePackage.items.feeHead']);
        abort_unless($enrollment->feePackage, 404);
        return view('financeaccounting::enrollments.edit', compact('enrollment'));
    }

    public function update(Request $request, ProgramEnrollment $enrollment): RedirectResponse
    {
        $data = $request->validate(['items' => ['required', 'array', 'min:1'], 'items.*.id' => ['required', 'integer'], 'items.*.amount' => ['required', 'numeric', 'min:0'], 'items.*.discount' => ['nullable', 'numeric', 'min:0']]);
        DB::transaction(function () use ($enrollment, $data) {
            $enrollment = ProgramEnrollment::whereKey($enrollment->id)->lockForUpdate()->firstOrFail();
            $package = StudentFeePackage::where('program_enrollment_id', $enrollment->id)->lockForUpdate()->firstOrFail();
            if ($package->installments()->exists() || $enrollment->challans()->exists() || $enrollment->payments()->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages(['items' => 'A fee package cannot be changed after installments, challans, or payments exist.']);
            }
            $existing = $package->items()->get()->keyBy('id');
            $ids = collect($data['items'])->pluck('id')->map(fn ($id) => (int) $id);
            if ($ids->unique()->count() !== $existing->count() || $ids->count() !== $existing->count() || $ids->diff($existing->keys())->isNotEmpty()) {
                throw \Illuminate\Validation\ValidationException::withMessages(['items' => 'The fee package items have changed. Please reload the page.']);
            }
            $gross = 0; $discountTotal = 0;
            foreach ($data['items'] as $item) {
                $amount = (float) $item['amount']; $discount = min($amount, (float) ($item['discount'] ?? 0));
                $existing[$item['id']]->update(['amount' => $amount, 'discount' => $discount, 'net_amount' => $amount - $discount]);
                $gross += $amount; $discountTotal += $discount;
            }
            $package->update(['gross_amount' => $gross, 'discount_amount' => $discountTotal, 'net_amount' => $gross - $discountTotal, 'status' => $gross - $discountTotal <= 0 ? 'paid' : 'unpaid']);
        });
        return redirect()->route('enrollments.show', $enrollment)->with('success', 'Fee package updated successfully.');
    }
}
