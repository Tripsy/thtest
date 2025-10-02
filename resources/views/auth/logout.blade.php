@extends('layout', [
    'meta_title' => 'Logout',
])

@section('content')
    <section class="container my-8">
        <div class="default-section form-section max-w-xl">
            <div class="form-part">
                Logout successful!
            </div>

            <div class="form-part">
                <a href="{{ url('auth.login') }}" class="btn">Login again</a>
            </div>
        </div>
    </section>
@endsection
