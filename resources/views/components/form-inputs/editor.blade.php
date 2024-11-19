<textarea name="{{ $name }}" id="{{ $id }}" {{ $attributes->merge(['class' => 'editor']) }}>{!! $value !!}</textarea>
<x-form-error name="{{ $name }}" />
@once
  @push('footer')
    <x-tinymce-js />
  @endpush
@endonce