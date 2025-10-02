@extends('layout', [
    'meta_title' => 'User / Create',
])

@push('header_extra')
    <script>
        handleOkUserCreate = async (contextElement, responseBody) => {
            console.log('Success data:', responseBody);

            contextElement.style.display = 'none';
            document.querySelector('#myFormSuccess').style.display = 'block';

            const urlUserView = responseBody.data?.urlUserView;

            if (urlUserView) {
                document.querySelector('#urlUserView').href = urlUserView;
            } else {
                document.querySelector('#urlUserView').remove();
            }
        }

        handleFormSubmitUserCreate = async (event) => {
            event.preventDefault();

            const fetchUrl = '{{ url('api.user.create') }}';

            const contextElement = document.querySelector('#myForm');
            const fetchBody = new FormData(contextElement);

            await executeFormFetch(contextElement, fetchUrl, fetchBody, handleOkUserCreate);
        }
    </script>
@endpush

@section('content')
    <section class="container my-8">
        <form class="default-section form-section max-w-xl" id="myForm" onsubmit="handleFormSubmitUserCreate(event)">
            <h1 class="form-part">
                Create user
            </h1>

            <div class="form-part">
                <div class="form-element">
                    <label for="name">Name</label>
                    <input
                            id="name"
                            name="name"
                            type="text"
                            placeholder="eg: John Doe"
                            autoComplete="name"
                    />
                </div>
            </div>

            <div class="form-part">
                <div class="form-element">
                    <label for="email">Email Address</label>
                    <input
                            id="email"
                            name="email"
                            type="email"
                            placeholder="eg: example@domain.com"
                            autoComplete="email"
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
                            autoComplete="new-password"
                    />
                </div>
            </div>

            <div class="form-part">
                <div class="form-element">
                    <label for="password">Confirm Password</label>
                    <input
                            id="password_confirm"
                            name="password_confirm"
                            type="text"
                            placeholder="Password confirmation"
                            autoComplete="new-password"
                    />
                </div>
            </div>

            @if($isAdmin)
            <div class="form-part">
                <div class="form-element">
                    <label for="password">Role</label>
                    <div class="role-options space-x-2">
                        @foreach ($roles as $role)
                            <label class="inline-flex items-center gap-1 cursor-pointer">
                                <input
                                        type="radio"
                                        name="role"
                                        value="{{ $role }}"
                                        class="form-radio text-blue-600 focus:ring focus:ring-blue-300"
                                        @if($role === 'client') checked @endif
                                >
                                <span>{{ ucfirst(strtolower($role)) }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <div class="form-part">
                <button type="submit" class="btn">
                    <span class="flex items-center gap-2">
                        Create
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
                User added with success!
            </div>

            <div class="form-part">
                <a id="urlUserView" href="" class="btn">View user</a>
                <a href="{{ url('user.create') }}" class="btn">Add new user</a>
                <a href="{{ url('auth.login') }}" class="btn">Go to login</a>
            </div>
        </div>
    </section>
@endsection
