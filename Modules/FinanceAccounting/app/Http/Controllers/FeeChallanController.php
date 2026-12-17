<?php

namespace Modules\FinanceAccounting\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\CatalogProgram;
use Modules\DataLibrary\Models\Institution;
use Modules\FinanceAccounting\Models\Bank;
use Modules\FinanceAccounting\Models\FeeChallan;

class FeeChallanController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:unpaid,partial,paid,cancelled'],
            'program_id' => ['nullable', 'integer', 'min:1'],
            'session_id' => ['nullable', 'integer', 'min:1'],
            'due_from' => ['nullable', 'date'],
            'due_to' => ['nullable', 'date', ...($request->filled('due_from') ? ['after_or_equal:due_from'] : [])],
        ]);
        $query = FeeChallan::with([
            'enrollment.student',
            'enrollment.sessionProgram.program',
        ]);
        if ($request->boolean('show_deleted')) $query->withTrashed();

        if (filled($filters['search'] ?? null)) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('challan_no', 'like', "%{$search}%")
                    ->orWhereHas('enrollment', function ($eq) use ($search) {
                        $eq->where('registration_no', 'like', "%{$search}%")
                            ->orWhere('roll_no', 'like', "%{$search}%")
                            ->orWhere('college_roll_number', 'like', "%{$search}%")
                            ->orWhereHas('student', fn ($sq) => $sq->where(function ($student) use ($search) { $student->whereNameMatches($search)->orWhere('cnic', 'like', "%{$search}%"); \App\Support\MaskedNumberSearch::addAlternatives($student, $search, ['cnic']); }));
                    });
            });
        }

        $query->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['program_id'] ?? null, fn ($q, $id) => $q->whereHas('enrollment.sessionProgram', fn ($offering) => $offering->where('program_id', $id)))
            ->when($filters['session_id'] ?? null, fn ($q, $id) => $q->whereHas('enrollment.sessionProgram', fn ($offering) => $offering->where('academic_session_id', $id)))
            ->when($filters['due_from'] ?? null, fn ($q, $date) => $q->whereDate('due_date', '>=', $date))
            ->when($filters['due_to'] ?? null, fn ($q, $date) => $q->whereDate('due_date', '<=', $date));

        $challans = $query->latest()->paginate(15)->withQueryString();

        $programs = CatalogProgram::withTrashed()->orderBy('title')->get(['id', 'title']);
        $sessions = AcademicSession::withTrashed()->orderBy('name')->get(['id', 'name']);
        return view('financeaccounting::challans.index', compact('challans', 'programs', 'sessions'));
    }

    public function show(FeeChallan $challan)
    {
        $challan->load([
            'enrollment.student',
            'enrollment.sessionProgram.academicSession',
            'enrollment.sessionProgram.program',
            'items.installment',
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
        $logoWidth = $logoHeight = 52;
        $media = $institution?->media->first();
        if ($media && Storage::disk('media')->exists($media->file_name)) {
            $contents = Storage::disk('media')->get($media->file_name);
            $imageInfo = @getimagesizefromstring($contents);
            if ($imageInfo && $imageInfo[0] > 0 && $imageInfo[1] > 0) {
                $scale = min(52 / $imageInfo[0], 52 / $imageInfo[1]);
                $logoWidth = max(1, (int) round($imageInfo[0] * $scale));
                $logoHeight = max(1, (int) round($imageInfo[1] * $scale));
            }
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
        return compact('challan', 'institution', 'bank', 'logo', 'logoWidth', 'logoHeight', 'includeFine') + ['printedAt' => now()];
    }

    public function destroy(FeeChallan $challan): RedirectResponse
    {
        if ($challan->ledger_amount !== null) return back()->with('error', 'Ledger challans must be cancelled from Student Ledgers.');
        if ((float) $challan->paid_amount > 0 || app(\Modules\FinanceAccounting\Services\HistoricalPaymentGuard::class)->exists('fee_challan_id', $challan->id)) {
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
