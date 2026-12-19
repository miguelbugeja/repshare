<form method="GET" action="{{ $action }}" class="mb-4">

    <div class="row align-items-end">

        <div class="col-md-5 mb-3">
            <label for="search">Search</label>

            <input
                type="text"
                name="search"
                id="search"
                class="form-control"
                placeholder="{{ $placeholder }}"
                value="{{ request('search') }}"
            >
        </div>

        {{ $slot }}

        <div class="col-md-3 mb-3">
            <button type="submit" class="btn btn-primary">
                Search
            </button>

            <a href="{{ $resetUrl }}" class="btn btn-secondary">
                Reset
            </a>
        </div>

    </div>

</form>