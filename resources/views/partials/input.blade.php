<div class="form-floating mb-3">
    <input
        type="{{$type}}"
        name="{{$name}}"
        id="{{$id}}"
        placeholder="{{$placeholder}}"
        @class([
            'form-control',
            'is-invalid' => $errors->has($name),
        ])
        value="{{ old($name) }}"
        {{$required ? 'required' : ''}}
    />
    <label for="{{$id}}">{{$placeholder}} 
        @if($required)
            <sup>*</sup>
        @endif
    </label>
    @if ($errors->has($name))
        <span class="invalid-feedback">{{ $errors->first($name) }}</span>
    @endif
</div>
