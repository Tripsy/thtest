@extends('layout', [
    'meta_title' => 'Balance / Update',
])

@push('header_extra')
    <script>
        handleOkBalanceCreate = async (contextElement, responseBody) => {
            console.log('Success data:', responseBody);

            contextElement.style.display = 'none';
            document.querySelector('#myFormSuccess').style.display = 'block';


            document.querySelector('#transactionTypeSuccess').textContent = responseBody.data.transaction_type;
            document.querySelector('#amountSuccess').textContent = responseBody.data.amount;
            document.querySelector('#currencySuccess').textContent = responseBody.data.currency;
        }

        handleFormSubmitBalanceCreate = async (event) => {
            event.preventDefault();

            const fetchUrl = '{{ url('api.balance.create') }}';

            const contextElement = document.querySelector('#myForm');
            const fetchBody = new FormData(contextElement);

            await executeFormFetch(contextElement, fetchUrl, fetchBody, handleOkBalanceCreate);
        }

        // Autocomplete functionality
        initUserAutocomplete = () => {
            const userInput = document.querySelector('#user_name');
            const userIdInput = document.querySelector('#user_id');
            const resultsContainer = document.querySelector('#user-autocomplete-results');
            let currentFocus = -1;

            userInput.addEventListener('input', function (e) {
                const query = e.target.value.trim();

                if (query.length < 2) {
                    hideResults();
                    return;
                }

                searchUsers(query);
            });

            userInput.addEventListener('keydown', function (e) {
                const items = resultsContainer.querySelectorAll('.autocomplete-item');

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    currentFocus = Math.min(currentFocus + 1, items.length - 1);
                    setActive(items);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    currentFocus = Math.max(currentFocus - 1, -1);
                    setActive(items);
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    if (currentFocus > -1 && items[currentFocus]) {
                        items[currentFocus].click();
                    }
                } else if (e.key === 'Escape') {
                    hideResults();
                }
            });

            // Hide results when clicking outside
            document.addEventListener('click', function (e) {
                if (!userInput.contains(e.target) && !resultsContainer.contains(e.target)) {
                    hideResults();
                }
            });

            function searchUsers(query) {
                const fetchUrl = '{{ url('api.user.find') }}';

                fetch(fetchUrl + `?name=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(users => {
                        showResults(users);
                    })
                    .catch(error => {
                        console.error('Autocomplete error:', error);
                        hideResults();
                    });
            }

            function showResults(users) {
                if (users.length === 0) {
                    hideResults();
                    return;
                }

                resultsContainer.innerHTML = '';
                currentFocus = -1;

                users.forEach(user => {
                    const item = document.createElement('div');
                    item.className = 'autocomplete-item';
                    item.innerHTML = `
                        <div class="font-medium">${escapeHtml(user.name)}</div>
                    `;

                    item.addEventListener('click', function () {
                        userInput.value = user.name;
                        userIdInput.value = user.id;
                        hideResults();
                    });

                    resultsContainer.appendChild(item);
                });

                resultsContainer.classList.remove('hidden');
            }

            function hideResults() {
                resultsContainer.classList.add('hidden');
                currentFocus = -1;
            }

            function setActive(items) {
                // Remove active class from all items
                for (let i = 0; i < items.length; i++) {
                    items[i].classList.remove('autocomplete-active');
                }

                // Add active class to current item
                if (currentFocus >= 0 && items[currentFocus]) {
                    items[currentFocus].classList.add('autocomplete-active');
                }
            }

            function escapeHtml(unsafe) {
                return unsafe
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;");
            }
        }

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', initUserAutocomplete);
    </script>
@endpush

@section('content')
    <section class="container my-8">
        <form class="default-section form-section max-w-xl" id="myForm" onsubmit="handleFormSubmitBalanceCreate(event)">
            <h1 class="form-part">
                Add expense / earning
            </h1>

            <div class="form-part">
                <div class="form-element">
                    <label for="user_name">Client</label>
                    <input type="hidden" name="user_id" id="user_id" value="{{ $user_id }}">
                    <input
                            id="user_name"
                            name="user_name"
                            type="text"
                            placeholder="eg: John Doe"
                            autoComplete="name"
                            value="{{ $user_name }}"
                    />
                    <div id="user-autocomplete-results" class="autocomplete-results hidden"></div>
                </div>
            </div>

            <div class="form-part">
                <div class="form-element">
                    <label for="amount">Amount</label>
                    <div class="flex items-center gap-2">
                        <input
                                id="amount"
                                name="amount"
                                type="number"
                                step="0.01"
                                placeholder="eg: 428"
                        />
                        @foreach ($currencies as $currency)
                            <label class="inline-flex items-center gap-1 cursor-pointer">
                                <input
                                        type="radio"
                                        name="currency"
                                        value="{{ $currency }}"
                                        class="form-radio text-blue-600 focus:ring focus:ring-blue-300"
                                        @if($currency === '$') checked @endif
                                >
                                <span>{{ $currency }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="form-part">
                <div class="form-element">
                    <label for="reference">Reference</label>
                    <input
                            id="reference"
                            name="reference"
                            type="text"
                            placeholder="eg: Order #123"
                    />
                </div>
            </div>

            <div class="form-part">
                <button type="submit" class="btn">
                    <span class="flex items-center gap-2">
                        Add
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
                New balance "<span id="transactionTypeSuccess"></span>" of <span id="amountSuccess"></span> <span id="currencySuccess"></span> added with success!
            </div>

            <div class="form-part">
                <a href="{{ url('balance.create') }}" class="btn">Add new expense / earning</a>
                <a href="{{ url('balance.find') }}" class="btn">View balance</a>
            </div>
        </div>
    </section>
@endsection
