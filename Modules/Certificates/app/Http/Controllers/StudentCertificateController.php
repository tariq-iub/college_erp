<?php

namespace Modules\Certificates\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Certificates\Models\Certificate;
use Modules\Certificates\Models\CertificateType;
use Modules\Certificates\Services\CertificateService;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;

/** Students ask for certificates here, and collect the signed copy from the office. */
class StudentCertificateController extends Controller
{
    public function __construct(private CertificateService $certificates, private StudentDirectory $students, private RegistrationRoster $registrations) {}

    public function index(Request $request): View
    {
        $own = $this->own($request);

        return view('certificates::student.index', [
            'people' => $this->certificates->describe($own), 'types' => CertificateType::where(['is_active' => true, 'student_can_request' => true])->orderBy('name')->get(),
            'certificates' => Certificate::with('type')->whereIn('registration_id', $own->keys())->latest('id')->paginate((int) setting('rows_per_page', 15)),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type_id' => ['required', 'integer', Rule::exists('certificate_types', 'id')->where('is_active', true)->where('student_can_request', true)],
            'registration_id' => ['required', 'integer', Rule::in($this->own($request)->keys())], 'purpose' => ['required', 'string', 'max:255'],
        ]);
        $this->certificates->request((int) $data['type_id'], (int) $data['registration_id'], $data['purpose'], $request->user()->id);

        return back()->with('success', 'Certificate requested. You can follow its status on this page.');
    }

    private function own(Request $request): Collection
    {
        $student = $this->students->idForUser($request->user()->id);

        return $student ? $this->registrations->forStudent($student)->where('status', '!=', 'pending') : collect();
    }
}
