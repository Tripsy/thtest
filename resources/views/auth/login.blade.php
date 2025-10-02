@extends('layout', [
    'meta_title' => 'Login',
])

@push('header_extra')
    <script>
        handleOkLogin = async (contextElement, responseBody) => {
            console.log('Success data:', responseBody);

            contextElement.style.display = 'none';
            document.querySelector('#myFormSuccess').style.display = 'block';
        }

        handleFormSubmitLogin = async (event) => {
            event.preventDefault();

            const fetchUrl = '{{ url('api.auth.login') }}';

            const contextElement = document.querySelector('#myForm');
            const fetchBody = new FormData(contextElement);

            await executeFormFetch(contextElement, fetchUrl, fetchBody, handleOkLogin);
        }
    </script>
@endpush

@section('content')
    <section class="container my-8">
        <form class="default-section form-section max-w-xl" id="myForm" onsubmit="handleFormSubmitLogin(event)">
            <h1 class="form-part text-2xl border-b border-gray-200 pb-4">
                Sign In
            </h1>

            <div class="form-part">
                <div class="form-element">
                    <label for="email">Email Address</label>
                    <input
                            id="email"
                            name="email"
                            type="email"
                            placeholder="eg: example@domain.com"
                            autoComplete="email"
                            value="engine@play-zone.ro"
                    />
                </div>
            </div>

            <div class="form-part">
                <div class="form-element">
                    <label for="password">Password</label>
                    <input
                            id="password"
                            name="password"
                            type="text"
                            placeholder="Password"
                            autoComplete="current-password"
                    />
                </div>
            </div>

            <div class="form-part">
                <button type="submit" class="btn">
                    <span class="flex items-center gap-2">
                        Login
                    </span>
                </button>
            </div>

            <div class="form-part">
                <div class="form-message"></div>
                <div class="form-errors"></div>
            </div>
        </form>

        <div class="default-section form-section max-w-xl hidden" id="myFormSuccess">
            <div class="form-part">
                Login successful!
            </div>

            <div class="form-part">
                <a href="{{ url('user.create') }}" class="btn">Add user</a>
                <a href="{{ url('balance.create') }}" class="btn">Update balance</a>
                <a href="{{ url('balance.find') }}" class="btn">View balance</a>
                <a href="{{ url('auth.logout') }}" class="btn">Logout</a>
            </div>
        </div>
    </section>
@endsection
