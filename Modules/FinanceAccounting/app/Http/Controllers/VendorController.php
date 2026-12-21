<?php
namespace Modules\FinanceAccounting\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FinanceAccounting\Http\Requests\SaveVendorRequest;
use Modules\FinanceAccounting\Models\Vendor;
class VendorController extends Controller {
    public function index(Request $request) {
        $search = trim((string) $request->input('search', ''));
        $vendors = Vendor::query()->when($request->boolean('show_deleted'), fn ($q) => $q->withTrashed())->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('code','like',"%{$search}%")->orWhere('name','like',"%{$search}%")))->orderBy('name')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        return view('financeaccounting::vendors.index', compact('vendors'));
    }
    public function create() { return view('financeaccounting::vendors.form', ['vendor'=>new Vendor]); }
    public function store(SaveVendorRequest $request) { Vendor::create($request->validated()); return redirect()->route('finance.vendors.index')->with('success','Vendor created.'); }
    public function edit(Vendor $vendor) { return view('financeaccounting::vendors.form', compact('vendor')); }
    public function update(SaveVendorRequest $request, Vendor $vendor) { $vendor->update($request->validated()); return redirect()->route('finance.vendors.index')->with('success','Vendor updated.'); }
    public function destroy(Vendor $vendor) { $vendor->delete(); return redirect()->route('finance.vendors.index')->with('success','Vendor deleted.'); }
    public function restore(int $id) { Vendor::onlyTrashed()->findOrFail($id)->restore(); return back()->with('success','Vendor restored.'); }
}
