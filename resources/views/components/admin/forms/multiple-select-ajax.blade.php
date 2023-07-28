<div class="row mb-5">
    <div class="col-md-12">
        <label for="{{ $id }}">{{ $label }}</label>
        <select name="{{ $name }}" id="{{ $id }}" class="form-select form-select-solid" data-placeholder="{{ $placeholder }}" data-allow-clear="true" multiple="multiple" data-ajax--url="{{ $url }}">
            <option></option>
            @if(isset($selectedCollection))
                @foreach($selectedCollection as $value)
                    <option value="{{ $value->id }}" selected>{{ $value->$optionLabel }}</option>
                @endforeach
            @endif
        </select>
        {{ $slot }}
    </div>
</div>
