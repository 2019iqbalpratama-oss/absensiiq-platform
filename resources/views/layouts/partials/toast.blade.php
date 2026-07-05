@if(session('success'))

<div id="toast-success"
     data-message="{{ session('success') }}"
     hidden>
</div>

@endif


@if(session('error'))

<div id="toast-error"
     data-message="{{ session('error') }}"
     hidden>
</div>

@endif