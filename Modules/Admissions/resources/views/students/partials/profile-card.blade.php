                <div class="card">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            @if($student->getFirstMediaUrl())
                                <img src="{{ $student->getFirstMediaUrl() }}" alt="Profile Picture"
                                    class="rounded-circle img-thumbnail"
                                    style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center text-secondary"
                                    style="width: 150px; height: 150px;">
                                    <i class="ti ti-user fs-1"></i>
                                </div>
                            @endif
                        </div>
                        <h4 class="mb-1">{{ trim($student->first_name . ' ' . $student->last_name) }}</h4>
                        <p class="text-muted mb-3">Father: {{ $student->father_name }}</p>
                        <x-status-badge :active="$student->status === 'active' ? true : ($student->status === 'draft' ? null : false)" :label="ucfirst($student->status)" />
                    </div>

                    <ul class="list-group list-group-flush border-top">
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">CNIC / B-Form</span>
                            <span class="fw-medium">{{ $student->cnic }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Gender</span>
                            <span class="fw-medium">{{ $student->gender }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Date of Birth</span>
                            <span class="fw-medium">{{ $student->dob?->format(setting('date_format', 'd-m-Y')) ?? '—' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Domicile</span>
                            <span class="fw-medium">{{ $student->domicile_title ?: '—' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Religion</span>
                            <span class="fw-medium">{{ $student->religion_title }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Blood Group</span>
                            <span class="fw-medium">{{ $student->blood_group ?? '—' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Phone</span>
                            <span class="fw-medium">{{ $student->contact_no ?: '—' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Email</span>
                            <span class="fw-medium">{{ $student->email ?: '—' }}</span>
                        </li>
                    </ul>
                </div>
