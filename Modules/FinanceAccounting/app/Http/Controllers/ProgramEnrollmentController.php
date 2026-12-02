<?php

namespace Modules\FinanceAccounting\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\Academics\Models\SessionProgram;
use Modules\DataLibrary\Models\FeeTemplate;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Models\StudentFeePackage;
use Modules\Admissions\Models\Student;

class ProgramEnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $query = ProgramEnrollment::with([
            'student',
            'sessionProgram.academicSession',
            'sessionProgram.program',
            'sessionProgram.university',
            'feePackage',
        ]);
        if ($request->boolean('show_deleted')) $query->withTrashed();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('registration_no', 'like', "%{$search}%")
                    ->orWhere('roll_no', 'like', "%{$search}%")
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
        $students = Student::with('media')->orderBy('first_name')->orderBy('last_name')->get();
        $sessionPrograms = SessionProgram::with(['academicSession', 'program', 'university'])
            ->where('is_active', true)
            ->get();

        return view('financeaccounting::enrollments.create', compact('students', 'sessionPrograms'));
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
            'student_id'         => [
                'required',
                'exists:students,id',
                Rule::unique('program_enrollments')->where(fn ($q) => $q->where('session_program_id', $request->session_program_id)->whereNull('deleted_at')),
            ],
            'session_program_id' => ['required', 'exists:session_programs,id'],
            'registration_no'    => ['required', 'string', 'max:100', 'unique:program_enrollments,registration_no'],
            'roll_no'            => [
                'required',
                'string',
                'max:100',
                Rule::unique('program_enrollments')->where(fn ($q) => $q->where('session_program_id', $request->session_program_id)->whereNull('deleted_at')),
            ],
            'enrollment_date'    => ['required', 'date'],
            'status'             => ['required', 'in:active,completed,dropped,frozen'],
            'remarks'            => ['nullable', 'string', 'max:1000'],
            'fee_template_id'    => ['nullable', 'exists:fee_templates,id'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.fee_head_id'=> ['required', 'exists:fee_heads,id'],
            'items.*.amount'     => ['required', 'numeric', 'min:0'],
            'items.*.discount'   => ['nullable', 'numeric', 'min:0'],
        ], [
            'student_id.unique' => 'This student is already enrolled in the selected session program.',
            'roll_no.unique'    => 'This roll number is already assigned in the selected session program.',
            'items.required'    => 'At least one fee head is required to create the student fee package.',
        ]);

        $enrollment = DB::transaction(function () use ($validated) {
            $enrollment = ProgramEnrollment::create([
                'student_id'         => $validated['student_id'],
                'session_program_id' => $validated['session_program_id'],
                'registration_no'    => $validated['registration_no'],
                'roll_no'            => $validated['roll_no'],
                'enrollment_date'    => $validated['enrollment_date'],
                'status'             => $validated['status'],
                'remarks'            => $validated['remarks'] ?? null,
            ]);

            $grossTotal = 0;
            $discountTotal = 0;
            $packageItems = [];

            foreach ($validated['items'] as $item) {
                $amount = (float) $item['amount'];
                $discount = min($amount, (float) ($item['discount'] ?? 0));
                $net = $amount - $discount;

                $grossTotal += $amount;
                $discountTotal += $discount;

                $packageItems[] = [
                    'fee_head_id' => $item['fee_head_id'],
                    'amount'      => $amount,
                    'discount'    => $discount,
                    'net_amount'  => $net,
                ];
            }

            $package = StudentFeePackage::create([
                'program_enrollment_id' => $enrollment->id,
                'fee_template_id'       => $validated['fee_template_id'] ?? null,
                'gross_amount'          => $grossTotal,
                'discount_amount'       => $discountTotal,
                'net_amount'            => $grossTotal - $discountTotal,
                'paid_amount'           => 0,
                'status'                => ($grossTotal - $discountTotal) <= 0 ? 'paid' : 'unpaid',
            ]);

            $package->items()->createMany($packageItems);

            return $enrollment;
        });

        return redirect()
            ->route('enrollments.show', $enrollment)
            ->with('success', 'Student enrolled and fee package assigned. Next, set up the installment plan.');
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
        $enrollment->load(['student', 'sessionProgram.academicSession', 'sessionProgram.program']);

        return view('financeaccounting::enrollments.edit', compact('enrollment'));
    }

    public function update(Request $request, ProgramEnrollment $enrollment): RedirectResponse
    {
        $validated = $request->validate([
            'registration_no' => ['required', 'string', 'max:100', Rule::unique('program_enrollments', 'registration_no')->ignore($enrollment->id)],
            'roll_no'         => [
                'required',
                'string',
                'max:100',
                Rule::unique('program_enrollments')
                    ->where(fn ($q) => $q->where('session_program_id', $enrollment->session_program_id)->whereNull('deleted_at'))
                    ->ignore($enrollment->id),
            ],
            'enrollment_date' => ['required', 'date'],
            'status'          => ['required', 'in:active,completed,dropped,frozen'],
            'remarks'         => ['nullable', 'string', 'max:1000'],
        ]);

        $enrollment->update($validated);

        return redirect()
            ->route('enrollments.show', $enrollment)
            ->with('success', 'Enrollment details updated successfully.');
    }

    public function destroy(ProgramEnrollment $enrollment): RedirectResponse
    {
        if ($enrollment->payments()->exists()) {
            return back()->with('error', 'Cannot delete an enrollment that already has recorded fee payments.');
        }

        $enrollment->delete();

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment deleted successfully.');
    }
}
