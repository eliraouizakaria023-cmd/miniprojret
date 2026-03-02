@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="page-title">
        <i class="bi bi-speedometer2"></i> Tableau de Bord
    </h1>

    <!-- Statistics Cards Row 1 -->
    <div class="row mb-4">
        <!-- Total Etudiants -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Étudiants</p>
                            <h3 class="mb-0">{{ $totalEtudiants }}</h3>
                        </div>
                        <div class="stat-icon" style="font-size: 2.5rem; color: #667eea;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light border-0">
                    <small class="text-muted">Total d'étudiants inscrits</small>
                </div>
            </div>
        </div>

        <!-- Total Classes -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Salles de Classe</p>
                            <h3 class="mb-0">{{ $totalClasses }}</h3>
                        </div>
                        <div class="stat-icon" style="font-size: 2.5rem; color: #f093fb;">
                            <i class="bi bi-door-closed"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light border-0">
                    <small class="text-muted">Nombre de classes</small>
                </div>
            </div>
        </div>

        <!-- Total Matieres -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Matières</p>
                            <h3 class="mb-0">{{ $totalMatieres }}</h3>
                        </div>
                        <div class="stat-icon" style="font-size: 2.5rem; color: #4facfe;">
                            <i class="bi bi-book-fill"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light border-0">
                    <small class="text-muted">Matières proposées</small>
                </div>
            </div>
        </div>

        <!-- Total Enseignants -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Enseignants</p>
                            <h3 class="mb-0">{{ $totalEnseignants }}</h3>
                        </div>
                        <div class="stat-icon" style="font-size: 2.5rem; color: #43e97b;">
                            <i class="bi bi-person-chalkboard"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light border-0">
                    <small class="text-muted">Nombre d'enseignants</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards Row 2 -->
    <div class="row mb-4">
        <!-- Moyenne Générale -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card border-0 shadow-sm h-100 bg-gradient">
                <div class="card-body" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1" style="opacity: 0.9;">Moyenne Générale</p>
                            <h2 class="mb-0">
                                {{ $moyenneGenerale ? number_format($moyenneGenerale, 2, ',', '') : '0,00' }}
                                <small>/20</small>
                            </h2>
                        </div>
                        <div style="font-size: 2.5rem; opacity: 0.3;">
                            <i class="bi bi-graph-up"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light border-0">
                    <small class="text-muted">Établissement</small>
                </div>
            </div>
        </div>


<style>
    .stat-icon {
        opacity: 0.1;
    }
    .page-title {
        color: #333;
        font-weight: 600;
        margin-bottom: 30px;
    }
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,.2) !important;
    }
</style>
@endsection
