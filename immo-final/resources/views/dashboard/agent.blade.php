@extends('layouts.app')

@section('title', 'Tableau de bord agent')

@section('content')
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="h4">Bonjour, {{ $agent->name }}</h1>
                    <p class="text-muted">Bienvenue sur le tableau de bord agent.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row gy-4">
        <div class="col-md-3">
            <div class="card border-primary h-100">
                <div class="card-body">
                    <h5 class="card-title">Biens</h5>
                    <p class="display-6">{{ $stats['total'] }}</p>
                    <p class="text-success">Disponibles : {{ $stats['available'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-secondary h-100">
                <div class="card-body">
                    <h5 class="card-title">Visites actives</h5>
                    <p class="display-6">{{ $stats['appointments'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-info h-100">
                <div class="card-body">
                    <h5 class="card-title">Vues</h5>
                    <p class="display-6">{{ $stats['views'] }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Vos biens</h5>
                </div>
                <div class="card-body">
                    @if($properties->count())
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Titre</th>
                                        <th>Catégorie</th>
                                        <th>Type</th>
                                        <th>Ville</th>
                                        <th>Prix</th>
                                        <th>Disponibilité</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($properties as $property)
                                        <tr>
                                            <td>{{ $property->title }}</td>
                                            <td>{{ ucfirst($property->category) }}</td>
                                            <td>{{ ucfirst($property->type) }}</td>
                                            <td>{{ $property->city }}</td>
                                            <td>{{ number_format($property->price, 0, ',', ' ') }} Ar</td>
                                            <td>{{ $property->is_available ? 'Disponible' : 'Indisponible' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{ $properties->links() }}
                    @else
                        <p class="text-muted">Aucun bien disponible pour le moment.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
