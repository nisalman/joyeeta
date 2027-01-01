@php
    if ($errors->any()) {
        toastr()->error($errors->first(), $errors->count() > 1 ? "{$errors->count()} fields need attention" : '');
    }
    if (session('successMsg')) {
        toastr()->success(session('successMsg'));
    }
@endphp
