@props(['name', 'label', 'bag' => 'default', 'id' => null, 'type' => 'text', 'value' => null])
@php
    $id ??= $bag.'-'.$name;
    $error = $errors->getBag($bag)->first($name);
    $isPassword = $type === 'password';
@endphp
<div class="field">
    <label for="{{ $id }}">{{ $label }}</label>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" required
            @unless ($isPassword) value="{{ $value }}" @endunless
            @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
            {{ $attributes }}>
    @endif
    @if ($error)
        <p class="error" id="{{ $id }}-error">{{ $error }}</p>
    @endif
</div>
