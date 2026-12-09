<?php

namespace Modules\FinanceAccounting\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Modules\DataLibrary\Models\Institution;
use Modules\FinanceAccounting\Models\Bank;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\FeeInstallment;
use Modules\FinanceAccounting\Models\ProgramEnrollment;

class FeeChallanController extends Controller
{
    public function index(Request $request)
    {
        $query = FeeChallan::with([
            'enrollment.student',
            'enrollment.sessionProgram.program',
        ]);
        if ($request->boolean('show_deleted')) $query->withTrashed();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('challan_no', 'like', "%{$search}%")
                    ->orWhereHas('enrollment', function ($eq) use ($search) {
                        $eq->where('registration_no', 'like', "%{$search}%")
                            ->orWhere('roll_no', 'like', "%{$search}%")
                            ->orWhereHas('student', fn ($sq) => $sq->whereNameMatches($search));
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $challans = $query->latest()->paginate(15)->withQueryString();

        return view('financeaccounting::challans.index', compact('challans'));
    }

    public function create(Request $request)
    {
        $enrollments = ProgramEnrollment::with(['student', 'sessionProgram.program', 'feePackage.installments'])
            ->where('status', 'active')
            ->get();

        $selectedEnrollment = null;
        if ($request->filled('enrollment_id')) {
            $selectedEnrollment = ProgramEnrollment::with([
                'student',
                'sessionProgram.academicSession',
                'sessionProgram.program',
                'feePackage.installments',
            ])->find($request->enrollment_id);
        }

        return view('financeaccounting::challans.create', compact('enrollments', 'selectedEnrollment'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'program_enrollment_id' => ['required', 'exists:program_enrollments,id'],
            'installment_ids'       => ['required', 'array', 'min:1'],
            'installment_ids.*'     => ['required', 'exists:fee_installments,id'],
            'issue_date'            => ['required', 'date'],
            'due_date'              => ['required', 'date', 'after_or_equal:issue_date'],
            'fine_amount'           => ['nullable', 'numeric', 'min:0'],
            'remarks'               => ['nullable', 'string', 'max:1000'],
        ]);

        $challan = DB::transaction(function () use ($validated) {
            $installments = FeeInstallment::whereIn('id', $validated['installment_ids'])
                ->whereIn('status', ['pending', 'partial'])
                ->get();

            abort_if($installments->isEmpty(), 422, 'Selected installments are already paid or have active challans.');

            $subtotal = $installments->sum(fn ($inst) => $inst->balance);
            $fine = (float) ($validated['fine_amount'] ?? 0);
            $challanNo = 'CH-' . now()->format('Ym') . '-' . strtoupper(Str::random(6));

            $challan = FeeChallan::create([
                'challan_no'            => $challanNo,
                'program_enrollment_id' => $validated['program_enrollment_id'],
                'issue_date'            => $validated['issue_date'],
                'due_date'              => $validated['due_date'],
                'subtotal'              => $subtotal,
                'fine_amount'           => $fine,
                'total_amount'          => $subtotal + $fine,
                'paid_amount'           => 0,
                'status'                => 'unpaid',
                'remarks'               => $validated['remarks'] ?? null,
            ]);

            foreach ($installments as $inst) {
                $challan->items()->create([
                    'fee_installment_id' => $inst->id,
                    'description'        => $inst->title . ' (Due: ' . $inst->due_date->format('d M, Y') . ')',
                    'amount'             => $inst->balance,
                ]);

                $inst->update(['status' => 'challan_generated']);
            }

            return $challan;
        });

        return redirect()
            ->route('challans.show', $challan)
            ->with('success', 'Fee challan generated successfully.');
    }

    public function show(FeeChallan $challan)
    {
        $challan->load([
            'enrollment.student',
            'enrollment.sessionProgram.academicSession',
            'enrollment.sessionProgram.program',
            'items.installment',
            'payments.receiver',
        ]);

        return view('financeaccounting::challans.show', compact('challan'));
    }

    public function print(Request $request, FeeChallan $challan)
    {
        return view('financeaccounting::challans.print', $this->voucherData($challan, $request->boolean('include_fine')) + ['isPdf' => false]);
    }

    public function downloadPdf(Request $request, FeeChallan $challan)
    {
        $data = $this->voucherData($challan, $request->boolean('include_fine')) + ['isPdf' => true];
        return Pdf::loadView('financeaccounting::challans.print', $data)->setPaper('a4', 'landscape')->download('fee-voucher-'.$challan->id.'.pdf');
    }

    private function voucherData(FeeChallan $challan, bool $includeFine): array
    {
        $challan->load([
            'enrollment.student',
            'enrollment.sessionProgram.academicSession',
            'enrollment.sessionProgram.program',
            'enrollment.sessionProgram.university',
            'items.installment',
        ]);
        $institution = Institution::with('media')->orderByDesc('is_active')->orderBy('id')->first();
        $bank = Bank::where('is_active', true)->where('is_collection_account', true)->orderBy('id')->first();
        $logo = null;
        $media = $institution?->media->first();
        if ($media && Storage::disk('media')->exists($media->file_name)) {
            $contents = Storage::disk('media')->get($media->file_name);
            $imageInfo = @getimagesizefromstring($contents);
            if ($imageInfo && in_array($imageInfo['mime'], ['image/png', 'image/jpeg', 'image/gif'], true)) {
                $logo = 'data:'.$imageInfo['mime'].';base64,'.base64_encode($contents);
            } elseif ($imageInfo && $imageInfo['mime'] === 'image/webp' && function_exists('imagecreatefromstring')) {
                $image = @imagecreatefromstring($contents);
                if ($image) {
                    ob_start(); imagepng($image); $png = ob_get_clean(); imagedestroy($image);
                    $logo = 'data:image/png;base64,'.base64_encode($png);
                }
            }
        }
        return compact('challan', 'institution', 'bank', 'logo', 'includeFine') + ['printedAt' => now()];
    }

    public function destroy(FeeChallan $challan): RedirectResponse
    {
        if ($challan->payments()->exists()) {
            return back()->with('error', 'Cannot cancel/delete a challan that already has payments.');
        }

        DB::transaction(function () use ($challan) {
            foreach ($challan->items as $item) {
                if ($item->installment && $item->installment->status === 'challan_generated') {
                    $item->installment->update([
                        'status' => $item->installment->paid_amount > 0 ? 'partial' : 'pending',
                    ]);
                }
            }
            $challan->delete();
        });

        return redirect()
            ->route('challans.index')
            ->with('success', 'Challan cancelled and installments restored.');
    }
}
