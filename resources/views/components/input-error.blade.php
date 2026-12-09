@props(['field'])

@error($field)
    <span class="input-error" role="alert">
        {{ $message }}
    </span>
@enderror
