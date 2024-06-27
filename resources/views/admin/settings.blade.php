@extends('admin.layouts.app')

@section('content')
  <x-section-container column="col-xl-6 col-lg-7">
    <x-slot name="title">
      {{ $title }}
    </x-slot>

    <x-slot name="breadcrumbs">
      <x-breadcrumbs url="{{ route('admin.dashboard') }}">
        <x-breadcrumb-item class="active" label="{{ $title }}" />
      </x-breadcrumbs>
    </x-slot>

    <x-form action="{{ route('admin.settings.update') }}" method="put">
      <x-form-group label="{{ __('Target Email') }}" inputId="target_email">
        <x-input name="target_email" :value="setting()->get('target_email')" required />
      </x-form-group>

      <x-button-save-changes />
    </x-form>
  </x-section-container>
@endsection