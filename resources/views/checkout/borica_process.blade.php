<form action="{{ config('borica.url') }}" id="borica-form" method="POST" style="display: none;">
    @foreach($data as $key => $value)
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endforeach
</form>

<script type="text/javascript">
    document.getElementById('borica-form').submit();
</script>
