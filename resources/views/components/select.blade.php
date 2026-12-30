@props(['label', 'name', 'options', 'selected' => null, 'placeholder' => 'اختار', 'all' => false, 'autosubmit' => false, 'required' => false])
{{-- $options: مصفوفة بسيطة ['غزة','رفح'] أو مفتاح=>نص ['sale'=>'للبيع'] --}}
@php
    $isAssoc = array_keys($options) !== range(0, count($options) - 1);
    $current = old($name, $selected);
@endphp
<label class="field">
    <span>{{ $label }}</span>
    <select name="{{ $name }}" @if($required) required @endif @if($autosubmit) data-autosubmit @endif {{ $attributes }}>
        <option value="">{{ $all ? 'الكل' : $placeholder }}</option>
        @foreach ($options as $key => $text)
            @php $value = $isAssoc ? $key : $text; @endphp
            <option value="{{ $value }}" @selected((string) $current === (string) $value)>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)<span class="field-error">{{ $message }}</span>@enderror
</label>
