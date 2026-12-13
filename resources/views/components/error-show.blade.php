    <div class="my-3 row align-items-end">
        <div class="col-md-4">
            @if ($errors->any())
                <div class="alert alert-danger ps-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
