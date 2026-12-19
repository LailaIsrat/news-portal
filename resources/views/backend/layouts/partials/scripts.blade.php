{{-- <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
</script> --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous">
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
{{-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script> --}}

<script src="https://code.jquery.com/jquery-4.1.0.min.js"
    integrity="sha256-hjRvPkFLO1JGZFMXGrzdpG6TlsHDyjp4PQeqLWRcMzk=" crossorigin="anonymous"></script>
{{-- <script src="https://cdn.tiny.cloud/1/{{ env('TINY_MCE_API_KEY') }}/tinymce/7/tinymce.min.js" referrerpolicy="origin">
</script> --}}
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('backend/js/scripts.js') }}"></script>
<script @cspNonce>
    if ('{{ session()->has('message') }}') {
        Swal.fire({
            position: "top-end",
            icon: "{{ session()->get('class') }}",
            toast: true,
            title: "{{ session()->get('message') }}",
            showConfirmButton: false,
            timer: 3000
        });
    }

    if (window.tinymce) {
        window.tinymce.init({
            selector: '.tinymce',
            skin: "{{ cache()->get('theme') === 'dark' ? 'oxide-dark' : 'oxide' }}",
            content_css: "{{ cache()->get('theme') === 'dark' ? 'dark' : '' }}",
            plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
        });
    }

    const resetFilters = () => {
        let url = new URL(window.location.href)
        url.search = '';
        window.location.href = url.toString()
    }

    $('#reset_fields').on('click', function() {
        resetFilters()
    })


    $('#per_page_input').on('change', function() {
        let per_page = $(this).val()
        $('input[name="per_page"]').val(per_page)
        $('#search_form').submit()
    })


    const handlePerPageOnLoad = () => {
        let urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('per_page')) {
            let perPageValue = urlParams.get('per_page');
            $('#per_page_input').val(perPageValue)
        }
    }
    handlePerPageOnLoad()

    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        const deleteButton = this;
        const deleteForm = $(deleteButton).closest('form').get(0);

        if (!deleteForm) {
            return;
        }

        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            // icon: "warning",
            showCancelButton: true,
            // confirmButtonColor: "#3085d6",
            confirmButtonColor: "#3a7d44",
            cancelButtonColor: "rgb(214, 68, 69)",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                deleteForm.requestSubmit();
            }
        });
    })


    $('#index-filter-toggle').on('click', function() {
        if ($(this).children('button').children('i').hasClass('fa-filter')) {
            $(this).children('button').children('i').addClass('fa-filter-circle-xmark').removeClass('fa-filter')
        } else {
            $(this).children('button').children('i').removeClass('fa-filter-circle-xmark').addClass('fa-filter')
        }
        $('#index-search').slideToggle('fast');
    })

    if ($("#index-search").length) {
        $("#index-filter-toggle").show();
    }

    if ("{{ isset($search) && count(array_filter(Arr::except($search, ['per_page', 'page']))) > 0 }}") {
        $(this).children('button').children('i').addClass('fa-filter-circle-xmark').removeClass('fa-filter')
        $('#index-search').slideDown('fast');
    }

    $('.select2').select2({
        theme: 'bootstrap-5'
    })
</script>



@stack('scripts')
