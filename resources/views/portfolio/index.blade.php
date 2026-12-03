@extends('layouts.app')

@section('content')
  @include('partials.hero')
  @include('partials.systems-catalog')
  @include('partials.services')
  @include('partials.pricing')
  @include('partials.process-faq')
  @include('partials.contact')
@endsection

@push('modals')
  @include('modals.system-detail')
  @auth
    @include('modals.add-system')
    @include('modals.edit-system')
    @include('modals.brand-settings')
  @endauth
@endpush
