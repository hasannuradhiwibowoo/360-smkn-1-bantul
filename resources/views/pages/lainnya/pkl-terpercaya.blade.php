@extends('layouts.app')

@section('title', 'PKL Terpercaya | SMK Negeri 1 Bantul')
@section('meta_description', 'Informasi PKL Terpercaya SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero title="PKL Terpercaya"
                 eyebrow="Lainnya"
                 :items="['Lainnya' => null, 'PKL Terpercaya' => null]" />

    <section class="min-h-64 bg-white" aria-label="Konten PKL Terpercaya"></section>

@endsection
