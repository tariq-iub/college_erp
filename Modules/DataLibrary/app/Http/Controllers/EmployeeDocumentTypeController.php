<?php

namespace Modules\DataLibrary\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Modules\DataLibrary\Models\EmployeeDocumentType;

class EmployeeDocumentTypeController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->string('search'));
        $items = EmployeeDocumentType::query()
            ->when($request->boolean('show_deleted'), fn ($query) => $query->withTrashed())
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->orderBy('sort_order')->orderBy('id')
            ->paginate((int) setting('rows_per_page', 15))->withQueryString();
        $canReorder = $search === '' && ! $request->boolean('show_deleted');

        return view('data-library::employee-document-types.index', compact('items', 'canReorder'));
    }

    public function create()
    {
        return view('data-library::employee-document-types.form', ['item' => new EmployeeDocumentType(['sort_order' => $this->nextOrder()])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['sort_order'] ??= $this->nextOrder();
        EmployeeDocumentType::create($data);

        return redirect()->route('employee-document-types.index')->with('success', 'Employee document created.');
    }

    public function edit(EmployeeDocumentType $employeeDocumentType)
    {
        return view('data-library::employee-document-types.form', ['item' => $employeeDocumentType]);
    }

    public function update(Request $request, EmployeeDocumentType $employeeDocumentType)
    {
        $employeeDocumentType->update($this->validated($request, $employeeDocumentType->id));

        return redirect()->route('employee-document-types.index')->with('success', 'Employee document updated.');
    }

    public function destroy(EmployeeDocumentType $employeeDocumentType)
    {
        $employeeDocumentType->delete();

        return redirect()->route('employee-document-types.index')->with('success', 'Employee document deleted.');
    }

    public function restore(int $id)
    {
        EmployeeDocumentType::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Employee document restored.');
    }

    public function reorder(Request $request)
    {
        $perPage = (int) setting('rows_per_page', 15);
        $data = $request->validate([
            'page' => ['required', 'integer', 'min:1'],
            'ids' => ['required', 'array', 'min:1', 'max:'.$perPage],
            'ids.*' => ['required', 'integer', 'distinct'],
            'expected_ids' => ['required', 'array', 'min:1', 'max:'.$perPage],
            'expected_ids.*' => ['required', 'integer', 'distinct'],
        ]);

        $orders = DB::transaction(function () use ($data, $perPage) {
            $all = EmployeeDocumentType::query()->orderBy('sort_order')->orderBy('id')->lockForUpdate()->pluck('id')->map(fn ($id) => (int) $id)->all();
            $offset = ((int) $data['page'] - 1) * $perPage;
            $current = array_slice($all, $offset, $perPage);
            $ids = array_map('intval', $data['ids']);
            $sameItems = count($ids) === count($current) && array_diff($current, $ids) === [];
            if ($current !== array_map('intval', $data['expected_ids']) || ! $sameItems) {
                throw ValidationException::withMessages(['ids' => 'The list changed. Refresh the page and try again.']);
            }

            array_splice($all, $offset, count($current), $ids);
            foreach ($all as $index => $id) {
                EmployeeDocumentType::whereKey($id)->update(['sort_order' => $index + 1]);
            }

            return collect($ids)->mapWithKeys(fn ($id, $index) => [$id => $offset + $index + 1])->all();
        });

        return response()->json(['orders' => $orders]);
    }

    private function nextOrder(): int
    {
        return (int) EmployeeDocumentType::withTrashed()->max('sort_order') + 1;
    }

    private function validated(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('employee_document_types')->ignore($id)],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['sometimes', 'required', 'integer', 'min:0', 'max:4294967295'],
        ]);
    }
}
