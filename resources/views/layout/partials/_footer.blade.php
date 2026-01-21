<!--begin::Javascript-->
<script>
    var baseUrl = "{{ url('/') }}";
    var translations = {
        "Deleted Successfully": "{{ translateContent('Deleted Successfully', session('locale', config('app.locale'))) }}",
        "We are facing some technical issue now": "{{ translateContent('We are facing some technical issue now', session('locale', config('app.locale'))) }}",
        "We are facing some technical issue now. Please try again after some time": "{{ translateContent('We are facing some technical issue now. Please try again after some time', session('locale', config('app.locale'))) }}",
        "Are you sure you want to delete it?": "{{ translateContent('Are you sure you want to delete it?', session('locale', config('app.locale'))) }}",
        "You wont be able to revert this action!!": "{{ translateContent('You wont be able to revert this action!!', session('locale', config('app.locale'))) }}",
        "Yes, delete it!": "{{ translateContent('Yes, delete it!', session('locale', config('app.locale'))) }}",
        "Status Changed Successfully": "{{ translateContent('Status Changed Successfully', session('locale', config('app.locale'))) }}",
        "Are you sure you want to change it?": "{{ translateContent('Are you sure you want to change it?', session('locale', config('app.locale'))) }}",
        "The status will be changed": "{{ translateContent('The status will be changed', session('locale', config('app.locale'))) }}",
        "Yes, Change it!": "{{ translateContent('Yes, Change it!', session('locale', config('app.locale'))) }}"
    };

    // Helper function to get translation
    function trans(key) {
        return translations[key] || key;
    }
</script>

<script src="{{ asset('assets/js/custom_js/cdn/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/custom_js/cdn/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
<script src="{{ asset('assets/js/custom_js/cdn/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/js/custom_js/cdn/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/custom_js/cdn/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('assets/js/custom_js/cdn/jquery-ui.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap-multiselect.min.js') }}"></script>
<script src="{{ asset('assets/js/toastr.js') }}"></script>
<script src="{{ asset('assets/js/operations.js') }}"></script>
<script src="{{ asset('assets/js/common.js') }}"></script>


<!--end::Custom Javascript-->

<script>
    $(document).ready(function() {
        const pageHeading = $('.page-heading').html().trim();
        if (pageHeading != '') {
            $('.title').html(`Toksta | ${pageHeading}`);
        } else {
            $('.title').html(`Toksta`);
        }
    });
    $(document).ready(function() {
        $(".dataTable").dataTable({});
    });
    $(window).on('load', function() {
        $("#preloader").fadeOut(1000);
    });
</script>

<!--end::Javascript-->
@stack('script')
