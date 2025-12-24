<div>
    @props(['field'])
    @error($field)
            <p class="text-red-500 text-sm mt-1 leading-tight">
            {{ $message }}
        </p>
    @enderror
</div>