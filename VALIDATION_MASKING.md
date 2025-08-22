
# Validation masking

This document explains how to enable client-side masking-related validation on the Form component.

## Quick summary

- enableMasking: turn on input masking behavior for the Form component.
- enableExtraRules: add extra validation rules that understand and validate masked values.

Enable both when you want the Form component to apply masks and to validate the underlying (unmasked) data.

## How to enable

Set both flags on the Form component. Examples:

Blade-style (Laravel/Blade components):

```
<x-form :enableMasking="true" :enableExtraRules="true">
	<!-- inputs with masks -->
</x-form>
```

JS/JSX-style (if applicable):

```
<Form enableMasking enableExtraRules>
	{/* inputs with masks */}
</Form>
```

Assumption: the Form component accepts boolean props named `enableMasking` and `enableExtraRules`. If your project uses different prop names or attribute conventions, adapt accordingly.

## Validating masked inputs

If you want masked inputs to be validated by the Form validation routine, add the `masked` CSS class to the form element you want the validation to run on. Example:

```
<!-- inputs that use masks -->
<input class="masked">
```

Notes:

- The `masked` class signals the client-side validation to treat inputs as masked and to apply the extra rules provided by `enableExtraRules`.
- Make sure masked inputs have proper `name` attributes so they are included in validation.
- Server-side validation should still validate the unmasked value as a best practice.

## Troubleshooting

- If validation still fails, confirm that the masking library/plugin is loaded and that `enableMasking` is active on the Form component.
- Ensure the form element that should be validated has the `masked` class (missing this class is the most common cause of masked inputs not being validated).

## Summary

1. Turn on `enableMasking` to enable input masks.
2. Turn on `enableExtraRules` to validate masked values correctly.
3. Add the `masked` class to the form element(s) you want validated.
