@extends('errors.minimal')

@section('title', __('Accès Interdit'))
@section('code', '403')
@section('message', __($exception->getMessage() ?: 'Accès Interdit'))
@section('description', __('Vous n\'avez pas les permissions nécessaires pour accéder à cette ressource.'))
