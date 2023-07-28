<div class="row mb-5">
    <div class="col-md-12">
        <label for="{{ $id }}">{{ $label }}</label>
        <select name="{{ $name }}" id="{{ $id }}" class="form-select form-select-solid" data-control="select2"
                data-placeholder="{{ $placeholder }}" data-allow-clear="true" multiple="multiple">
            <option></option>
            @foreach($collection as $value)
                <option value="{{ $value->id }}"
                        @if(in_array($value->id, $selectedCollection)) selected @endif>{{ $value->$optionLabel }}</option>
            @endforeach
        </select>
        {{ $slot }}
    </div>
</div>

