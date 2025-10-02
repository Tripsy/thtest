@extends('layout', [
    'meta_title' => 'User / View',
])

@section('content')
    <section class="container my-8">
        <div class="default-section max-w-xl">
            <h1 class="mb-4">
                View user
            </h1>

            <table class="mb-4 space-y-2">
                <tr>
                    <td>Name:</td>
                    <td>{{ $user['name'] }}</td>
                </tr>
                <tr>
                    <td>Email:</td>
                    <td>{{ $user['email'] }}</td>
                </tr>
                <tr>
                    <td>Role:</td>
                    <td>{{ $user['role'] }}</td>
                </tr>
                <tr>
                    <td>Created at:</td>
                    <td>{{ $user['created_at'] }}</td>
                </tr>
                <tr>
                    <td>Updated at:</td>
                    <td>{{ $user['created_at'] }}</td>
                </tr>
            </table>

            <a href="{{ url('balance.create', [], false, ['user_id' => $user['id']]) }}" class="btn">Update balance</a>
        </div>
    </section>
@endsection
