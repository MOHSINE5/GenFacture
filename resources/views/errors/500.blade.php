@extends('errors.minimal')

@section('title', __('Erreur Serveur'))
@section('code', '500')
@section('message', __('Erreur Interne du Serveur'))
@section('description', __('Une erreur inattendue est survenue. Nous travaillons à la résoudre. Veuillez réessayer plus tard.'))
