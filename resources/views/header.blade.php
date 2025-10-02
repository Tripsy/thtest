<header class="container py-4 flex justify-between">
    <div>
        @if($auth->isAuthenticated())
            Welcome, {{ $auth->userName }}

            @if (empty($isAuthOperation))
                / <a href="{{ url('auth.logout') }}">Logout</a>
            @endif
        @else
            {{ config('APP_NAME') }}

            @if (empty($isAuthOperation))
                / <a href="{{ url('auth.login') }}">Login</a>
            @endif
        @endif
    </div>
    <ul class="flex gap-4">
        <li>
            <a href="{{ url('index') }}">Home</a>
        </li>
        <li>
            <a href="{{ url('user.create') }}">Add user</a>
        </li>

{{--        @if(empty($isAuthOperation))--}}
{{--            @if($auth->isAuthenticated())--}}
{{--                <li>--}}
{{--                    <a href="{{ url('auth.logout') }}">Logout</a>--}}
{{--                </li>--}}
{{--            @else--}}
{{--                <li>--}}
{{--                    <a href="{{ url('auth.login') }}">Login</a>--}}
{{--                </li>--}}
{{--            @endif--}}
{{--        @endif--}}
        <li>
            <a href="{{ url('balance.find') }}">View balance</a>
        </li>
        @if(empty($isAuthOperation) && $auth->isAuthenticated())
            <li>
                <a href="{{ url('balance.create') }}">Update balance</a>
            </li>
        @endif
    </ul>
</header>
