@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">📊 Tableau de bord</h2>

    <div class="row">

        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5>👨‍🎓 Élèves</h5>
                    <h2>{{ $studentsCount }}</h2>
                    <a href="{{ route('students.index') }}" class="btn btn-sm btn-primary">
                        Voir
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5>👨‍🏫 Enseignants</h5>
                    <h2>{{ $teachersCount }}</h2>
                    <a href="{{ route('teachers.index') }}" class="btn btn-sm btn-primary">
                        Voir
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5>🏫 Classes</h5>
                    <h2>{{ $classroomsCount }}</h2>
                    <a href="{{ route('classrooms.index') }}" class="btn btn-sm btn-primary">
                        Voir
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5>📚 Matières</h5>
                    <h2>{{ $subjectsCount }}</h2>
                    <a href="{{ route('subjects.index') }}" class="btn btn-sm btn-primary">
                        Voir
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
