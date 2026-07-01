@extends('layouts.app')

@section('title', 'Edit Subject')
@section('page-title', 'Edit Subject')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>Edit Subject</h1>
        <p>{{ $subject->code }} — {{ $subject->name }}</p>
    </div>
    <a href="{{ route('admin.subjects.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div class="card" style="max-width:680px;">
    <form action="{{ route('admin.subjects.update', $subject) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-row form-row-2">
            <div class="form-group">
                <label class="form-label" for="code">Subject Code</label>
                <input id="code" type="text" name="code" class="form-control" value="{{ old('code', $subject->code) }}" required style="text-transform:uppercase;">
                @error('code')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="units">Units</label>
                <input id="units" type="number" name="units" class="form-control" value="{{ old('units', $subject->units) }}" required min="1" max="10" step="0.5">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="name">Subject Name</label>
            <input id="name" type="text" name="name" class="form-control" value="{{ old('name', $subject->name) }}" required>
            @error('name')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="description">Description</label>
            <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $subject->description) }}</textarea>
        </div>
        <div class="form-row form-row-2">
            <div class="form-group">
                <label class="form-label" for="instructor_id">Instructor</label>
                <select id="instructor_id" name="instructor_id" class="form-control" required>
                    @foreach($instructors as $inst)
                    <option value="{{ $inst->id }}" {{ old('instructor_id', $subject->instructor_id) == $inst->id ? 'selected' : '' }}>{{ $inst->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="department_id">Department</label>
                <select id="department_id" name="department_id" class="form-control" required>
                    @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ old('department_id', $subject->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="semester_id">Semester / Term</label>
            <select id="semester_id" name="semester_id" class="form-control" required>
                @foreach($semesters as $sem)
                <option value="{{ $sem->id }}" {{ old('semester_id', $subject->semester_id) == $sem->id ? 'selected' : '' }}>{{ $sem->name }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex;gap:12px;margin-top:8px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Subject</button>
            <a href="{{ route('admin.subjects.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
