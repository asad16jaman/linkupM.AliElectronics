<!-- Toast container - top-right -->
<div aria-live="polite" aria-atomic="true" style="position: fixed; top: 1rem; right: 1rem; z-index: 1080;">

    {{-- Success toast --}}
    @if(session('success'))
    <div id="toastSuccess" class="toast bg-success text-white d-flex justify-content-between align-items-center px-3" role="alert" aria-live="assertive" aria-atomic="true" data-delay="5000">
        <div class="toast-body">
            {!! session('success') !!}
        </div>
        <button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    {{-- Error toast --}}
    @if(session('error'))
    <div id="toastError" class="toast bg-danger text-white d-flex justify-content-between align-items-center px-3" role="alert" aria-live="assertive" aria-atomic="true" data-delay="7000">
        <div class="toast-body">
            {!! session('error') !!}
        </div>
        <button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif
</div>
