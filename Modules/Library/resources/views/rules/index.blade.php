@extends('layouts.app')
@section('title', 'Library Rules')
@section('page-title', 'Library Rules')

@section('content')
<div class="content">
    <x-page-header title="Library Rules" subtitle="A change applies to new loans and renewals. Books already out keep their due date and fine." />
    @include('partials.alerts')
    <x-directory-table title="Lending Rules" description="Employees are not fined." :records="$rules" record-label="rule">
        <thead><tr><th scope="col">Borrower</th><th scope="col">Loan Days</th><th scope="col">Most Books at Once</th><th scope="col">Renewals</th><th scope="col">Fine per Day</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @foreach ($rules as $rule)
            @php($form = 'rule-'.$rule->id)
            <tr><td class="fw-bold">{{ \Modules\Library\Models\Loan::BORROWERS[$rule->borrower_type] }}</td>
                @foreach (['loan_days' => ['Loan Days', 1, 365], 'max_books' => ['Most Books at Once', 1, 100], 'max_renewals' => ['Renewals', 0, 50]] as $name => [$label, $min, $max])<td><input form="{{ $form }}" type="number" name="{{ $name }}" min="{{ $min }}" max="{{ $max }}" value="{{ $rule->$name }}" class="form-control" aria-label="{{ $label }}" required></td>@endforeach
                <td>@if ($rule->borrower_type === 'student')<input form="{{ $form }}" type="number" name="fine_per_day" min="0" max="100000" value="{{ $rule->fine_per_day }}" class="form-control" aria-label="Fine per Day" required>@else — @endif</td>
                <td class="text-end"><form method="POST" id="{{ $form }}" action="{{ route('library.rules.update', $rule) }}">@csrf @method('PUT')<button type="submit" class="btn btn-sm btn-outline-primary">Save</button></form></td></tr>
        @endforeach
        </tbody>
    </x-directory-table>
</div>
@endsection
