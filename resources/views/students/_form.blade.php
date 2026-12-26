@csrf

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    @foreach (['admission_number' => 'Admission Number', 'name' => 'Student Name', 'guardian_name' => 'Guardian Name', 'guardian_contact' => 'Guardian Contact'] as $field => $label)
        <div class="col-md-6">
            <label class="form-label">{{ $label }}</label>
            <input type="text" name="{{ $field }}" value="{{ old($field, $student->$field) }}" class="form-control">
        </div>
    @endforeach

    <div class="col-md-6">
        <label class="form-label">Date of Birth</label>
        <input type="date" name="date_of_birth" class="form-control"
               value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}">
    </div>

    @foreach (['class' => \App\Models\Student::CLASSES, 'section' => \App\Models\Student::SECTIONS, 'status' => \App\Models\Student::STATUSES] as $field => $options)
        <div class="col-md-6">
            <label class="form-label">{{ ucfirst($field) }}</label>
            <select name="{{ $field }}" class="form-select">
                <option value="">Select</option>
                @foreach ($options as $option)
                    <option @selected(old($field, $student->$field) == $option)>{{ $option }}</option>
                @endforeach
            </select>
        </div>
    @endforeach
</div>

<div class="mt-3">
    <label class="form-label">Photo (jpg/png, max 1 MB)</label>
    <input type="file" name="photo" class="form-control">
</div>

<div class="mt-4">
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
</div>