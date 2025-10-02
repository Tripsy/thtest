@extends('layout', [
    'meta_title' => 'Balance / Update',
])

@section('content')
<section class="container">
    <div class="default-section">
        <h1 class="mb-4">Balance</h1>

        <div class="mb-4">
            <form action="{{ url('balance.find') }}" method="GET" class="form-section">
                <div class="form-part grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="form-element">
                        <label for="name">Client</label>
                        <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ $filter['name'] }}"
                        >
                    </div>

                    <div class="form-element">
                        <label for="startDate">Start Date</label>
                        <input
                                type="date"
                                name="startDate"
                                id="startDate"
                                value="{{ $filter['startDate'] }}"
                        >
                    </div>

                    <div class="form-element">
                        <label for="endDate">End Date</label>
                        <input
                                type="date"
                                name="endDate"
                                id="endDate"
                                value="{{ $filter['endDate'] }}"
                        >
                    </div>

                    <div class="form-element flex justify-end gap-2">
                        <button
                                type="submit"
                                class="btn bg-blue-600 text-white hover:bg-blue-700"
                        >
                            Filter
                        </button>

                        <a href="{{ url('balance.find') }}"
                                class="btn bg-gray-200 text-gray-700 hover:bg-gray-300"
                        >
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <table class="min-w-full divide-y divide-gray-200 shadow rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
            <tr>
                <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">ID</th>
                <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Client</th>
                <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Type</th>
                <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Amount</th>
                <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Date</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
            @foreach ($results as $row)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 text-sm text-gray-800">{{ $row['id'] }}</td>
                    <td class="px-4 py-2 text-sm text-blue-600">
                        <a href="{{ url('user.view', ['id' => $row['user_id']]) }}" class="hover:underline">
                            {{ $row['user_name'] }}
                        </a>
                    </td>
                    <td class="px-4 py-2 text-sm text-gray-800">{{ $row['transaction_type'] }}</td>
                    <td class="px-4 py-2 text-sm text-gray-800 font-medium {{ $row['transaction_type'] == 'credit' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $row['amount'] }} {{ $row['currency'] }}
                    </td>
                    <td class="px-4 py-2 text-sm text-gray-600">{{ $row['created_at'] }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

</section>
@endsection
