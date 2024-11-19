<textarea name="{{ $name }}" id="{{ $id }}" {{ $attributes->merge(['class' => 'form-control']) }}>{!! $value !!}</textarea>
<x-form-error name="{{ $name }}" />
