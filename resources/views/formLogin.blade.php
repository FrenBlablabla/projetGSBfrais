@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>Liste des employés</h1>
    </div>
        <thead>
        <tr>
            <th>Civilité</th>
        </tr>
        </thead>
        @foreach($employes as $emp)
            <tr>
                <td>{{$emp->civilite}}</td>
                <td>{{$emp->nom}}</td>
                <td>{{$emp->prenom}}</td>
                <td>{{$emp->interet}}</td>
                <td>{{$emp->profil}}</td>
                <td>{{$emp->message}}</td>
            </tr>
        @endforeach
@endsection
