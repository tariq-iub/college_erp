@php
    $isEdit = $announcement->exists;
    $selectedSession = (string) old('session_id', $announcement->session_id);
    $selectedProgram = (string) old('program_id', $announcement->program_id);
    $checkedStudents = array_map('intval', (array) old('student_ids', $selectedStudentIds));
    $existingAttachment = $announcement->getFirstMedia('attachments');
    $publishedValue = old('published_at', $announcement->published_at?->format('Y-m-d\TH:i'));
    $expiresValue = old('expires_at', $announcement->expires_at?->format('Y-m-d\TH:i'));
    $isActive = (string) old('is_active', $announcement->exists ? (int) $announcement->is_active : 1) === '1';
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <h2 class="fs-17 mb-0">Announcement Details</h2>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title', $announcement->title) }}"
                           class="form-control @error('title') is-invalid @enderror"
                           placeholder="e.g., Mid-Term Examination Schedule"
                           maxlength="255"
                           required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                    <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="">Select Type</option>
                        @foreach (\App\Models\Announcement::TYPES as $value => $label)
                            <option value="{{ $value }}" @selected(old('type', $announcement->type) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="message" class="form-label">Message / Description <span class="text-danger">*</span></label>
                    <textarea id="message"
                              name="message"
                              rows="8"
                              class="form-control @error('message') is-invalid @enderror"
                              placeholder="Write the full announcement message here."
                              required>{{ old('message', $announcement->message) }}</textarea>
                    @error('message')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h2 class="fs-17 mb-0">Audience Targeting</h2>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="session_id" class="form-label">Session</label>
                    <select id="session_id" name="session_id" class="form-select @error('session_id') is-invalid @enderror">
                        <option value="">All Sessions</option>
                        @foreach ($sessions as $session)
                            <option value="{{ $session->id }}" @selected($selectedSession === (string) $session->id)>
                                {{ $session->name }}@if ($session->code) ({{ $session->code }})@endif
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Leave as All Sessions to target every student.</div>
                    @error('session_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="program_id" class="form-label">Program</label>
                    <select id="program_id" name="program_id" class="form-select @error('program_id') is-invalid @enderror" @disabled(! $selectedSession)>
                        <option value="">All Programs</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}" @selected($selectedProgram === (string) $program->id)>
                                {{ $program->title }}@if ($program->code) ({{ $program->code }})@endif
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Select a session to load its programs.</div>
                    @error('program_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="student_ids" class="form-label">Specific Students</label>
                    <select id="student_ids"
                            name="student_ids[]"
                            multiple
                            class="form-select erp-select2 @error('student_ids') is-invalid @enderror"
                            @disabled(! $selectedSession)>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" @selected(in_array((int) $student->id, $checkedStudents, true))>
                                {{ trim($student->first_name . ' ' . $student->last_name) }}@if ($student->enrollment_roll) ({{ $student->enrollment_roll }})@endif — {{ $student->cnic }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Leave empty to target the whole class, or select specific students.</div>
                    @error('student_ids')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @error('student_ids.*')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="fs-17 mb-0">Attachment &amp; Schedule</h2>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="attachment" class="form-label">Attachment (Optional)</label>
                    <input type="file"
                           id="attachment"
                           name="attachment"
                           accept=".jpg,.jpeg,.png,.pdf"
                           class="form-control @error('attachment') is-invalid @enderror">
                    <div class="form-text">Allowed formats: JPG, JPEG, PNG, PDF (Max size: 2 MB)</div>
                    <div id="attachment-client-error" class="text-danger small mt-1 d-none" role="alert"></div>
                    @error('attachment')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if ($existingAttachment)
                        <div class="mt-3">
                            <div class="small text-secondary mb-2">Current Attachment</div>
                            @include('partials.announcement-attachment', ['attachment' => $existingAttachment])
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="remove_attachment" name="remove_attachment" value="1" @checked(old('remove_attachment'))>
                                <label class="form-check-label" for="remove_attachment">Remove Current Attachment</label>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="published_at" class="form-label">Published Date</label>
                            <input type="datetime-local"
                                   id="published_at"
                                   name="published_at"
                                   value="{{ $publishedValue }}"
                                   class="form-control @error('published_at') is-invalid @enderror">
                            <div class="form-text">Leave blank to publish immediately.</div>
                            @error('published_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="expires_at" class="form-label">Expiry Date</label>
                            <input type="datetime-local"
                                   id="expires_at"
                                   name="expires_at"
                                   value="{{ $expiresValue }}"
                                   class="form-control @error('expires_at') is-invalid @enderror">
                            <div class="form-text">Leave blank for no expiry.</div>
                            @error('expires_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <input type="hidden" name="is_active" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked($isActive)>
                                <label class="form-check-label" for="is_active">Active Status</label>
                            </div>
                            <div class="form-text">Inactive announcements are hidden from students.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="ti ti-device-floppy me-2" aria-hidden="true"></i>{{ $isEdit ? 'Update Announcement' : 'Save Announcement' }}
            </button>
            <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </div>
</form>

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">
@endpush

@push('js')
    <script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const programsUrl = @json(route('admin.announcements.programs'));
        const studentsUrl = @json(route('admin.announcements.students'));
        const sessionSelect = document.getElementById('session_id');
        const programSelect = document.getElementById('program_id');
        const studentsSelect = document.getElementById('student_ids');
        const hasJquery = typeof window.jQuery !== 'undefined';

        const select2Options = {
            width: '100%',
            selectionCssClass: 'form-select erp-select2-selection',
            dropdownCssClass: 'erp-select2-dropdown',
            placeholder: 'All Students',
            allowClear: true,
            closeOnSelect: false
        };

        const initStudentsSelect = (disabled) => {
            if (!studentsSelect) return;
            if (hasJquery && jQuery(studentsSelect).data('select2')) {
                jQuery(studentsSelect).select2('destroy');
            }
            studentsSelect.disabled = disabled;
            if (hasJquery) {
                jQuery(studentsSelect).select2(select2Options);
            }
        };

        if (sessionSelect && programSelect && studentsSelect) {
            initStudentsSelect(Boolean(studentsSelect.disabled));

            const fetchJson = async (url) => {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!response.ok) throw new Error('Request failed');
                return response.json();
            };

            const loadPrograms = async (sessionId) => {
                programSelect.innerHTML = '<option value="">All Programs</option>';
                if (!sessionId) {
                    programSelect.disabled = true;
                    return;
                }
                programSelect.disabled = true;
                try {
                    const data = await fetchJson(`${programsUrl}?session_id=${encodeURIComponent(sessionId)}`);
                    (data.programs || []).forEach((program) => {
                        const option = document.createElement('option');
                        option.value = program.id;
                        option.textContent = program.label || program.title;
                        programSelect.appendChild(option);
                    });
                    programSelect.disabled = false;
                } catch (error) {
                    programSelect.disabled = true;
                }
            };

            const loadStudents = async (sessionId, programId) => {
                studentsSelect.innerHTML = '';
                initStudentsSelect(true);
                if (!sessionId) return;
                const params = new URLSearchParams({ session_id: sessionId });
                if (programId) params.set('program_id', programId);
                try {
                    const data = await fetchJson(`${studentsUrl}?${params.toString()}`);
                    (data.students || []).forEach((student) => {
                        const option = document.createElement('option');
                        option.value = student.id;
                        option.textContent = student.label || student.name;
                        studentsSelect.appendChild(option);
                    });
                    initStudentsSelect(false);
                } catch (error) {
                    initStudentsSelect(true);
                }
            };

            sessionSelect.addEventListener('change', async () => {
                const sessionId = sessionSelect.value;
                studentsSelect.innerHTML = '';
                initStudentsSelect(true);
                await loadPrograms(sessionId);
                await loadStudents(sessionId, null);
            });

            programSelect.addEventListener('change', async () => {
                const sessionId = sessionSelect.value;
                if (!sessionId) return;
                await loadStudents(sessionId, programSelect.value || null);
            });
        }

        const fileInput = document.getElementById('attachment');
        const fileError = document.getElementById('attachment-client-error');
        if (fileInput) {
            const maxSize = 2 * 1024 * 1024;
            const allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
            const showFileError = (message) => {
                if (!fileError) return;
                fileError.textContent = message || '';
                fileError.classList.toggle('d-none', !message);
                fileInput.classList.toggle('is-invalid', Boolean(message));
            };

            const validateFile = () => {
                const file = fileInput.files && fileInput.files[0];
                if (!file) {
                    showFileError('');
                    return true;
                }
                const extension = file.name.split('.').pop().toLowerCase();
                if (!allowedExtensions.includes(extension)) {
                    fileInput.value = '';
                    showFileError('Only JPG, JPEG, PNG, and PDF files are allowed.');
                    return false;
                }
                if (file.size > maxSize) {
                    fileInput.value = '';
                    showFileError('File size must not exceed 2 MB.');
                    return false;
                }
                showFileError('');
                return true;
            };

            fileInput.addEventListener('change', validateFile);
            fileInput.addEventListener('invalid', () => fileInput.classList.add('is-invalid'));

            if (fileInput.form) {
                fileInput.form.addEventListener('submit', (event) => {
                    if (!validateFile()) {
                        event.preventDefault();
                        event.stopImmediatePropagation();
                    }
                }, true);
            }
        }
    });
    </script>
@endpush
