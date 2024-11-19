<x-auth.input-field type="date" name="date" id="datesearch" required="true" place=""
    val="{{ request()->date ?? now()->format('Y-m-d') }}" label="" extra-attributes="onchange=changeDate()" />

<x-auth.input-field type="hidden" name="" id="baseUrl" required="true" place="" extraclasses="onclick='this.showPicker()'"
    val="{{ isset($route) ? $route : route('schedule', ['date' => '']) . '/' }}" label="" />

<script>
    function changeDate() {
        let date = document.getElementById('datesearch').value;
        let baseUrl = document.getElementById('baseUrl').value;

        @if (isset($route))
            let routeUrl = "{{ route($route, ':date') }}".replace(':date', date);
            baseUrl = routeUrl;
        @else
            baseUrl = `${baseUrl}${date}`;
        @endif

        window.location.href = baseUrl;
    }
</script>
