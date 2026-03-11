@extends('layouts.app')

@section('title', 'Analytics')
@section('page-title', 'Analytics | Survey')
@section('content')

    <div class="p-6 max-w-8xl mx-auto">

        {{-- Page Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                Survey Analytics Report
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Survey analytics report of District AI training programs
            </p>
        </div>


        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Survey Analytics Report
                </h3>
            </div>

            {{-- Scrollable Content Area --}}
            <div class="flex-1 p-6">
                {{-- Actual page content --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-6">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        <div class="bg-blue-50 p-6 rounded-lg shadow">
                            <h4 class="text-sm text-gray-600">Total Responses</h4>
                            <p class="text-3xl font-bold text-blue-700">{{ $totalResponses }}</p>
                        </div>

                    </div>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        
                        <div class="bg-white p-6 rounded-lg shadow mt-6">
                            <h3 class="text-lg font-semibold mb-4">Computer Proficiency</h3>
                            <div class="relative h-72">
                                <canvas id="computerChart"></canvas>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow mt-6">
                            <h3 class="text-lg font-semibold mb-4">AI Awareness</h3>
                            <div class="relative h-72">
                                <canvas id="heardChart"></canvas>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow mt-6">
                            <h3 class="text-lg font-semibold mb-4">AI Usage</h3>
                            <div class="relative h-72">
                                <canvas id="usageChart"></canvas>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow mt-6">
                            <h3 class="text-lg font-semibold mb-4">Work Challenges</h3>
                            <div class="relative h-72">
                                <canvas id="challengeChart"></canvas>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow mt-6">
                            <h3 class="text-lg font-semibold mb-4">Interest Areas</h3>
                            <div class="relative h-72">
                                <canvas id="interestChart"></canvas>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow mt-6">
                            <h3 class="text-lg font-semibold mb-4">Digital Skills</h3>
                            <div class="relative h-72">
                                <canvas id="skillChart"></canvas>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    document.addEventListener("DOMContentLoaded", function () {

new Chart(document.getElementById('computerChart'), {
    type: 'pie',
    data: {
        labels: @json($computerLabels),
        datasets: [{
            data: @json($computerData),
            backgroundColor: ['#ef4444','#f59e0b','#10b981']
        }]
    }
});

new Chart(document.getElementById('heardChart'), {
    type: 'doughnut',
    data: {
        labels: @json($heardLabels),
        datasets: [{
            data: @json($heardData),
            backgroundColor: ['#3b82f6','#ef4444']
        }]
    }
});

new Chart(document.getElementById('usageChart'), {
    type: 'bar',
    data: {
        labels: @json($usedLabels),
        datasets: [{
            label: 'Responses',
            data: @json($usedData),
            backgroundColor: '#6366f1'
        }]
    }
});

new Chart(document.getElementById('challengeChart'), {
    type: 'bar',
    data: {
        labels: @json($challengeLabels),
        datasets: [{
            label: 'Responses',
            data: @json($challengeData),
            backgroundColor: '#f97316'
        }]
    },
    options:{ indexAxis:'y' }
});

new Chart(document.getElementById('interestChart'), {
    type: 'bar',
    data: {
        labels: @json($interestLabels),
        datasets: [{
            label: 'Interest',
            data: @json($interestData),
            backgroundColor: '#10b981'
        }]
    }
});

new Chart(document.getElementById('skillChart'), {
    type: 'radar',
    data: {
        labels: @json($skillLabels),
        datasets: [{
            label: 'Average Skill',
            data: @json($skillData),
            backgroundColor:'rgba(99,102,241,0.2)',
            borderColor:'#6366f1'
        }]
    },
    options:{
        scales:{ r:{min:0,max:5}}
    }
});

});

</script>