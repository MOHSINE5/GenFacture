@extends('errors.minimal')

@section('title', __('Erreur de Connexion'))
@section('code', 'DB')
@section('message', __('Erreur de Connexion à la Base de Données'))
@section('description', __('Nous n\'avons pas pu nous connecter à la base de données. Veuillez vérifier que le serveur de base de données est en cours d\'exécution.'))
