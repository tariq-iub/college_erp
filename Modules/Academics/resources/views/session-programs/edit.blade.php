@extends('layouts.app')

@section('title', 'Edit Session Program')
@section('page-title', 'Edit Session Program')

@section('content')
    <div class="content">

        <x-page-header
                title="Edit Session Program"
                subtitle="Update the academic session, program, or active status."
        />

        @include('partials.alerts')

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Session Program Information</h5>
            </div>

            <form method="POST" action="{{ route('session-programs.update', $sessionProgram) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-7"><div class="row g-3">

                        <div class="col-md-6">
                            <label for="academic_session_id" class="form-label">
                                Academic Session <span class="text-danger">*</span>
                            </label>
                            <select
                                    name="academic_session_id"
                                    id="academic_session_id"
                                    class="form-select @error('academic_session_id') is-invalid @enderror"
                                    required
                            >
                                <option value="">-- Select Academic Session --</option>
                                @foreach($sessions as $session)
                                    <option
                                            value="{{ $session->id }}"
                                            @selected(old('academic_session_id', $sessionProgram->academic_session_id) == $session->id)
                                    >
                                        {{ $session->name }} ({{ $session->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('academic_session_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="program_id" class="form-label">
                                Program <span class="text-danger">*</span>
                            </label>
                            <select
                                    name="program_id"
                                    id="program_id"
                                    class="form-select @error('program_id') is-invalid @enderror"
                                    required
                            >
                                <option value="">-- Select Program --</option>
                                @foreach($programs as $program)
                                    <option
                                            value="{{ $program->id }}"
                                            @selected(old('program_id', $sessionProgram->program_id) == $program->id)
                                    >
                                        {{ $program->title }} @if(!empty($program->code)) ({{ $program->code }}) @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('program_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <div class="form-check form-switch mt-2">
                                <input
                                        type="hidden"
                                        name="is_active"
                                        value="0"
                                >
                                <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        id="is_active"
                                        @checked(old('is_active', $sessionProgram->is_active))
                                >
                                <label class="form-check-label" for="is_active">
                                    Active Session Program
                                </label>
                            </div>
                        </div>

                        @include('academics::session-programs.letter-field', ['section' => 'input'])
                        </div></div>
                        @include('academics::session-programs.letter-field', ['section' => 'preview'])
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('session-programs.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-device-floppy"></i>
                        Update Session Program
                    </button>
                </div>

            </form>
        </div>

    </div>
@endsection
