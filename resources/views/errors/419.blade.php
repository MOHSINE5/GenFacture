@extends('errors.minimal')

@section('title', __('Session Expirée'))
@section('code', '419')
@section('message', __('Page Expirée'))
@section('description', __('Votre session a expiré pour des raisons de sécurité. Veuillez actualiser la page et réessayer.'))
