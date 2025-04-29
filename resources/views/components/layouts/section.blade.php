<div class="body_contents px-0 mb-4">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 align-self-center">
        <h4 class="page_title">{{ $title }}</h4>
      </div>
      <div class="col-lg-6 text-lg-end text-center">
        {{ $buttons ?? '' }}
      </div>
    </div>
    {{ $breadcrumbs ?? '' }}

    <div {{ $attributes }}>
      <div class="row">
        <div class="{{ $column }}">
          <x-alert type="success" message="{{ session('success') }}" />
          <x-alert type="danger" message="{{ session('error') }}" />
          {{ $slot }}
        </div>
        {{ $anotherColumn ?? '' }}
      </div>
    </div>
  </div>
</div>