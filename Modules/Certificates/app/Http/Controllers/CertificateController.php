<?php

namespace Modules\Certificates\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Certificates\Models\Certificate;
use Modules\Certificates\Models\CertificateType;
use Modules\Certificates\Services\CertificateService;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\Settings\Services\SettingsService;

class CertificateController extends Controller
{
    public function __construct(private CertificateService $certificates) {}

    public function index(Request $request, StudentDirectory $students, RegistrationRoster $registrations): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255'], 'status' => ['nullable', Rule::in(array_keys(Certificate::STATUSES))]]);
        $search = trim($filters['search'] ?? '');
        $list = Certificate::with('type')->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('number', 'like', '%'.addcslashes($search, '%_\\').'%')
                ->orWhereIn('registration_id', collect($students->matching($search))->flatMap(fn ($id) => $registrations->forStudent($id)->pluck('id')))))
            ->orderByRaw("CASE WHEN status = 'requested' THEN 0 ELSE 1 END")->latest('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();

        return view('certificates::issued.index', ['certificates' => $list, 'people' => $this->certificates->people($list->pluck('registration_id')), 'filters' => $filters]);
    }

    public function create(int $registration): View
    {
        $types = CertificateType::where('is_active', true)->orderBy('name')->get();

        return view('certificates::issued.create', ['person' => $this->certificates->people([$registration])->first() ?? abort(404), 'types' => $types, 'problems' => $types->mapWithKeys(fn ($type) => [$type->id => $this->certificates->problems($type, $registration)])]);
    }

    public function store(Request $request, int $registration): RedirectResponse
    {
        $data = $request->validate(['type_id' => ['required', 'integer'], 'purpose' => ['nullable', 'string', 'max:255']]);
        $certificate = $this->certificates->issueNow((int) $data['type_id'], $registration, $data['purpose'] ?? null, $request->user()->id);

        return redirect()->route('certificates.issued.show', $certificate)->with('success', 'Certificate issued. Print it for signature and stamp.');
    }

    public function show(int $certificate): View
    {
        $certificate = Certificate::with('type')->findOrFail($certificate);
        $problems = $certificate->status === 'requested' ? $this->certificates->problems($certificate->type, $certificate->registration_id) : [];
        $body = $certificate->body;
        if ($certificate->status === 'requested') {
            try {
                $body = $this->certificates->wording($certificate->type, $certificate->registration_id, $certificate->purpose);
            } catch (ValidationException $exception) {
                $problems = [...$problems, ...$exception->validator->errors()->all()];
            }
        }

        return view('certificates::issued.show', ['certificate' => $certificate, 'person' => $this->certificates->people([$certificate->registration_id])->first(), 'problems' => $problems, 'body' => $body]);
    }

    public function issue(Request $request, int $certificate): RedirectResponse
    {
        $this->certificates->issue($certificate, $request->user()->id);

        return back()->with('success', 'Certificate issued. Print it for signature and stamp.');
    }

    public function reject(Request $request, int $certificate): RedirectResponse
    {
        $this->certificates->reject($certificate, $this->reason($request), $request->user()->id);

        return back()->with('success', 'Request rejected.');
    }

    public function revoke(Request $request, int $certificate): RedirectResponse
    {
        $this->certificates->revoke($certificate, $this->reason($request), $request->user()->id);

        return back()->with('success', 'Certificate cancelled.');
    }

    public function print(SettingsService $settings, int $certificate): View
    {
        return view('certificates::issued.print', ['certificate' => Certificate::where('status', 'issued')->findOrFail($certificate), 'institution' => $settings->institution(), 'logo' => $settings->logoDataUri()]);
    }

    private function reason(Request $request): string
    {
        return $request->validate(['reason' => ['required', 'string', 'max:255']])['reason'];
    }
}
