@extends('layouts.app')

@section('title', 'Analytics')
@section('page-title', 'Analytics | Graph')
@section('content')

    <div class="p-6 max-w-8xl mx-auto">

        {{-- Page Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                Analytics Report
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Analytics report of District AI training programs
            </p>
        </div>


        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Feedback Analytics Report
                </h3>
            </div>

            {{-- Scrollable Content Area --}}
            <div class="flex-1 p-6">
                {{-- Actual page content --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-blue-50 p-6 rounded-lg shadow">
                            <h4 class="text-sm text-gray-600">Total Feedback Submitted</h4>
                            <p class="text-3xl font-bold text-blue-700">{{ $totalRatings }}</p>
                        </div>

                        <div class="bg-green-50 p-6 rounded-lg shadow">
                            <h4 class="text-sm text-gray-600">Average Rating</h4>
                            <p class="text-3xl font-bold text-green-700">{{ $avgOverall }} / 5</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
                        <div class="bg-white p-6 rounded-lg shadow h-auto mt-8">
                            <h3 class="text-lg font-semibold mb-4">District Ranking</h3>
                            <canvas id="districtChart"></canvas>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white p-6 rounded-lg shadow mt-8">
                            <h3 class="text-lg font-semibold mb-4">Average Rating by Section</h3>
                            <div class="relative h-72">
                                <canvas id="sectionChart"></canvas>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow mt-8">
                            <h3 class="text-lg font-semibold mb-4">Question Wise Rating</h3>
                            <div class="relative h-72">
                                <canvas id="questionChart"></canvas>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        
    </div>
@endsection
@php
    $questionFullText = [
        "Objectives clearly explained",
        "Content relevant to office work",
        "Topics appropriate for district level",
        "Theory & practical balance",
        "Enhanced AI understanding",
        "Trainer subject knowledge",
        "Trainer clarity",
        "Hands-on useful",
        "Queries addressed",
        "Delivery engaging",
        "Venue adequate",
        "Schedule appropriate",
        "Materials useful",
        "Met expectations",
        // "Recommend programme",
        "Interested advanced training",
        "Interested cyber security",
        "Interested IT skills",
        "Improves service delivery",
        "Advanced courses regularly conducted"
    ];
@endphp
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {

        const fullSections = @json($sectionFullLabels);
        const sectionChart = new Chart(
            document.getElementById('sectionChart'),
            {
                type: 'bar',
                data: {
                    labels: @json($sectionLabels),
                    datasets: [{
                        label: 'Average Rating',
                        data: @json($sectionData),
                        backgroundColor: [
                            '#3b82f6',
                            '#10b981',
                            '#f59e0b',
                            '#8b5cf6'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        tooltip: {
                            callbacks: {
                                title: function (context) {
                                    return fullSections[context[0].dataIndex];
                                },
                                label: function (context) {
                                    return "Average Rating: " + context.raw + " / 5";
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: "Training Sections"
                            }
                        },
                        y: {
                            beginAtZero: true,
                            max: 5,
                            title: {
                                display: true,
                                text: "Rating"
                            }
                        }
                    }
                }
            }
        );
        const fullQuestions = @json($questionFullText);
        const questionChart = new Chart(
            document.getElementById('questionChart'),
            {
                type: 'bar',
                data: {
                    labels: fullQuestions,
                    datasets: [{
                        label: "Question's Average Rating",
                        data: @json($questionData),
                        backgroundColor: '#6366f1'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        tooltip: {
                            callbacks: {
                                title: function (context) {
                                    const index = context[0].dataIndex;
                                    return fullQuestions[index];
                                },
                                label: function (context) {
                                    return "Average Rating: " + context.raw;
                                }
                            }
                        }
                    },

                    scales: {

                        x: {
                            ticks: {
                                display: false
                            },
                            title: {
                                display: true,
                                text: "Feedback's Questions",
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                }
                            }
                        },

                        y: {
                            beginAtZero: true,
                            max: 5,
                            title: {
                                display: true,
                                text: "Rating"
                            }
                        }
                    }
                }
            }
        );

        const districtColors = @json($districtLabels).map((_, i) => {
            const hue = Math.floor((360 / @json($districtLabels).length) * i);
            return `hsl(${hue}, 70%, 55%)`;
        });
        const districtChart = new Chart(
            document.getElementById('districtChart'),
            {
                type: 'bar',
                data: {
                    labels: @json($districtLabels),
                    datasets: [{
                        label: 'Average Rating',
                        data: @json($districtData),
                        backgroundColor: districtColors
                    }]
                },
                options: {
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return "Rating: " + context.raw;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                maxRotation: 60,
                                minRotation: 45
                            }
                        },
                        y: {
                            min: 0,
                            max: 5,
                            beginAtZero: true
                        }
                    }
                }
            }
        );

    });
</script>