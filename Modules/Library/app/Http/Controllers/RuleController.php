<?php

namespace Modules\Library\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Library\Models\LibraryRule;

class RuleController extends Controller
{
    public function index(): View
    {
        return view('library::rules.index', ['rules' => LibraryRule::orderBy('id')->get()]);
    }

    public function update(Request $request, int $rule): RedirectResponse
    {
        $rule = LibraryRule::findOrFail($rule);
        $rule->update($request->validate(['loan_days' => ['required', 'integer', 'between:1,365'], 'max_books' => ['required', 'integer', 'between:1,100'], 'max_renewals' => ['required', 'integer', 'between:0,50'], 'fine_per_day' => [$rule->borrower_type === 'student' ? 'required' : 'exclude', 'integer', 'between:0,100000']]));

        return back()->with('success', 'Library rules saved.');
    }
}
