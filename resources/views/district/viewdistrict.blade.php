@extends('layouts.app')

@section('title', 'Distict')
@section('page-title', 'District | View')
@section('content')

    <div class="h-full p-6">

        {{-- Page Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                District Overview
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                View and manage all district-wise AI training programs
            </p>
        </div>

        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 h-[calc(100%-80px)] flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    District List
                </h3>

                {{-- Actions --}}
                {{-- <div class="flex items-center gap-2">
                    <button class="px-4 py-2 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        + Add District
                    </button>
                </div> --}}
            </div>

            <div class="flex-1 overflow-y-auto p-6">
                @if(Auth::user()->role_id != 3)
                    <div class="mb-6 flex flex-col sm:flex-row gap-4 justify-between">
                        <input type="text" id="districtSearch" placeholder="Search district..."
                            class="border rounded-lg px-4 py-2 w-full sm:w-64 focus:ring-2 focus:ring-indigo-400">

                        <input type="date" id="dateFilter" 
                            class="border rounded-lg px-4 py-2 w-full sm:w-56 focus:ring-2 focus:ring-indigo-400">
                    </div>
                @endif
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                    @foreach($districts as $district)

                                <div class="district-card group relative bg-gradient-to-br from-indigo-50 to-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-xl transform hover:-translate-y-2 transition-all duration-300 ease-in-out"
                                    data-name="{{ strtolower($district->DSM_DSNM) }}"
                                    data-date="{{ $district->DSM_training_date ? \Carbon\Carbon::parse($district->DSM_training_date)->format('Y-m-d') : '' }}">

                                    <div
                                        class="absolute inset-0 bg-indigo-100 opacity-0 group-hover:opacity-20 rounded-xl transition duration-300 pointer-events-none">
                                    </div>
                                    @php
                                        $today = \Carbon\Carbon::today();
                                        $trainingDate = $district->DSM_training_date
                                            ? \Carbon\Carbon::parse($district->DSM_training_date)
                                            : null;

                                        if (!$trainingDate) {
                                            $status = 'Not Started';
                                            $statusColor = 'bg-red-200 text-red-600';
                                        } elseif ($trainingDate->isToday()) {
                                            $status = 'Live';
                                            $statusColor = 'bg-red-400 text-black animate-pulse';
                                        } elseif ($trainingDate->lt($today)) {
                                            $status = 'Completed';
                                            $statusColor = 'bg-green-200 text-green-700';
                                        } else {
                                            $status = 'Upcoming';
                                            $statusColor = 'bg-blue-200 text-blue-700';
                                        }
                                    @endphp
                                    <div class="mt-1 mb-4 flex items-center justify-between">
                                        <h4
                                            class="text-lg font-semibold text-gray-800 group-hover:text-indigo-700 transition duration-300">
                                            {{ $district->DSM_DSNM }}
                                        </h4>
                                        <span class="inline-block px-3 py-1 text-xs rounded-full font-medium {{ $statusColor }}">
                                            {{ $status }}
                                        </span>
                                    </div>
                                    <div class="mt-2 flex items-center justify-between">
                                        <p class="text-sm text-gray-500">Training Date:</p>
                                        @if($trainingDate)
                                            <span class="text-xs text-gray-500">
                                                {{ $trainingDate->format('d M Y') }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="mt-5 pt-4 border-t flex justify-between items-center">
                                        <span class="text-xs text-gray-400">
                                            AI Training Program
                                        </span>
                                        <a href="{{ route('district.details', $district->DSM_DSCD) }}"
                                            class="text-indigo-600 text-sm font-medium hover:text-indigo-800 transition">
                                            View Details
                                        </a>

                                    </div>
                                </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const searchInput = document.getElementById('districtSearch');
        const dateFilter = document.getElementById('dateFilter');
        const cards = document.querySelectorAll('.district-card');

        function filterCards() {
            const searchValue = searchInput.value.toLowerCase();
            const selectedDate = dateFilter.value;

            cards.forEach(card => {

                const name = card.dataset.name;
                const date = card.dataset.date;

                let matchSearch = name.includes(searchValue);
                let matchDate = true;

                if (selectedDate) {
                    matchDate = date === selectedDate;
                }

                if (matchSearch && matchDate) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        searchInput.addEventListener('keyup', filterCards);
        dateFilter.addEventListener('change', filterCards);

    });
</script>