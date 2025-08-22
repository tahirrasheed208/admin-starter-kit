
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

## Mask examples (jquery.inputmask)

This project includes jquery.inputmask (see `resources/views/components/input-masking.blade.php`). Below are ready-to-copy examples that use the `data-inputmask` attribute on inputs.

```html
<!-- US phone -->
<input type="text" name="phone" data-inputmask="'mask': '(999) 999-9999'" placeholder="(123) 456-7890">

<!-- US Social Security Number -->
<input type="text" name="ssn" data-inputmask="'mask': '999-99-9999'" placeholder="123-45-6789">

<!-- Date (mm/dd/yyyy) using alias -->
<input type="text" name="date" data-inputmask="'alias': 'datetime', 'inputFormat': 'mm/dd/yyyy'" placeholder="MM/DD/YYYY">

<!-- Currency (prefix + decimals) -->
<input type="text" name="amount" data-inputmask="'alias': 'currency', 'prefix': '$ ', 'rightAlign': false" placeholder="$ 1,234.56">

<!-- Credit card -->
<input type="text" name="credit_card" data-inputmask="'mask': '9999 9999 9999 9999'" placeholder="1234 5678 9012 3456">
```

Notes:

- After adding `data-inputmask` attributes, make sure the inputmask plugin is initialized (the project loads the script in `input-masking.blade.php`). A typical initialization is `$(document).ready(function(){ $":input".inputmask(); });`.
- Use the `masked` class on the form or inputs you want validated by the Form component (see above).

## File upload validation examples (jquery-validation)

Below are common examples using `data-rule-*` and `data-msg-*` attributes with the jQuery Validation plugin (and its additional methods). These examples assume numeric size values are in bytes.

```html
<!-- Single file: extension + max file size (2 MB) -->
<input type="file" name="avatar"
	data-rule-extension="jpg,png"
	data-msg-extension="Please upload a JPG or PNG image."
	data-rule-maxsize="2097152"
	data-msg-maxsize="File must be 2 MB or smaller.">

<!-- Multiple files: allow up to 5 files, each up to 1MB, only jpg/png -->
<input type="file" name="photos[]" multiple
	data-rule-extension="jpg,png"
	data-msg-extension="Allowed: jpg, png."
	data-rule-maxfiles="5"
	data-msg-maxfiles="You can upload up to 5 files."
	data-rule-maxsize="1048576"
	data-msg-maxsize="Each file must be 1 MB or smaller.">

<!-- Collective size: total of all files must be <= 5MB -->
<input type="file" name="attachments[]" multiple
	data-rule-maxsizetotal="5242880"
	data-msg-maxsizetotal="Total upload size must be 5 MB or smaller.">

<!-- Combined example: extensions, per-file size and total size -->
<input type="file" name="documents[]" multiple
	data-rule-extension="pdf,doc,docx"
	data-msg-extension="Only PDF or Word files are allowed."
	data-rule-maxsize="3145728"
	data-msg-maxsize="Each file must be 3 MB or smaller."
	data-rule-maxsizetotal="15728640"
	data-msg-maxsizetotal="All files combined must be 15 MB or smaller.">
```
