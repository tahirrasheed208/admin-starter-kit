<form method="{{ $spoofMethod ? 'POST' : $method }}" id="{{ $id }}"
  @if ($hasFiles) enctype="multipart/form-data" @endif {{ $attributes }}>
  @unless (in_array($method, ['HEAD', 'GET', 'OPTIONS'], true))
    @csrf
  @endunless

  @if ($spoofMethod)
    @method($method)
  @endif

  {{ $slot }}
</form>

@if (!$novalidate)
  @once
    @push('footer')
      <x-validation-js />
    @endpush
  @endonce
@endif

@if ($enableExtraRules)
  @once
    @push('footer')
      <x-extra-methods />
    @endpush
  @endonce
@endif

@if ($enableMasking)
  @once
    @push('footer')
      <x-input-masking />
      <script>
        $.validator.addMethod(
          "masked",
          function(value, element) {
            return this.optional(element) || $(element).inputmask("isComplete");
          },
          "Invalid format"
        );

        $.validator.classRuleSettings.masked = {
          masked: true
        };
      </script>
    @endpush
  @endonce

  @push('footer')
    <script>
      $("#{{ $id }} input").inputmask({
        greedy: false
      });
    </script>
  @endpush
@endif

@if (!$customrules && !$novalidate)
  @push('footer')
    <script type="text/javascript">
      $("#{{ $id }}").validate();
    </script>
  @endpush
@endif
