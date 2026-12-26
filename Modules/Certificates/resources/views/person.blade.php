<section class="card mb-4">
    <div class="card-header"><h2 class="fs-17 mb-0">Student</h2></div>
    <div class="card-body"><div class="row g-3">
        @foreach (['Name' => $person->student?->name, 'Father Name' => $person->student?->father_name, 'Program' => trim($person->program?->program.' '.$person->program?->session), 'College Roll Number' => $person->registration->college_roll_number, 'Registration Number' => $person->registration->registration_no, 'Status' => Str::title($person->registration->status)] as $label => $value)<div class="col-md-4"><small class="text-muted d-block">{{ $label }}</small><span class="fw-bold">{{ $value ?: '—' }}</span></div>@endforeach
    </div></div>
</section>
