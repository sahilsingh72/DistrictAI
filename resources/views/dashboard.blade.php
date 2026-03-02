@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <style>
        .custom-calendar-tooltip {
            position: absolute;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #ffffff;
            padding: 8px 14px;
            font-size: 12px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
            pointer-events: none;
            z-index: 9999;
            white-space: nowrap;
            transform: translate(-50%, -120%);
            opacity: 0;
            transition: all 0.25s ease;
        }

        .custom-calendar-tooltip::after {
            content: "";
            position: absolute;
            bottom: -6px;
            left: 50%;
            transform: translateX(-50%);
            border-width: 6px;
            border-style: solid;
            border-color: #7c3aed transparent transparent transparent;
        }

        .fc-daygrid-event {
            background: transparent !important;
            border: none !important;
            padding: 2px 0 !important;
            margin: 2px 0 !important;
        }

        .fc-daygrid-event:hover {
            transform: scale(1.3);
            transition: 0.2s ease;
        }

        .fc-daygrid-day-events {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-top: 4px;
        }

        .highlight-dot {
            transform: scale(1.8) !important;
            box-shadow: 0 0 0 4px rgba(255, 193, 7, 0.4),
                0 0 15px rgba(255, 193, 7, 0.9);
            border-radius: 50% !important;
            animation: dotPulse 1.2s infinite;
            z-index: 20;
        }

        @keyframes dotPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.6);
            }

            70% {
                box-shadow: 0 0 0 8px rgba(255, 193, 7, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(255, 193, 7, 0);
            }
        }


        .fc-day-today {
            animation: todayBlink 2s infinite alternate;
        }

        /* Soft glow animation */
        @keyframes todayBlink {
            0% {
                box-shadow: 0 0 0px rgba(184, 165, 131, 0.4);
            }

            50% {
                box-shadow: 0 0 20px rgba(245, 158, 11, 0.9);
            }

            100% {
                box-shadow: 0 0 0px rgba(245, 158, 11, 0.4);
            }
        }
    </style>


    <div class="h-auto p-6 bg-gradient-to-tr from-indigo-50 via-indigo-100 to-red-50">
        <div class="mb-2">
            <h2 class="text-2xl font-semibold text-gray-800">
                Dashboard
            </h2>
        </div>
    </div>
    <div class="h-auto p-6 bg-gradient-to-br from-indigo-50 via-indigo-100 to-purple-500">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            {{-- district --}}
            <a href="{{ route('district.view') }}">
                <div class="group relative overflow-hidden bg-gradient-to-br from-indigo-500 to-indigo-900 
                            text-white p-6 rounded-2xl shadow-xl transition-all duration-500 
                            hover:-translate-y-3 hover:shadow-2xl">

                    {{-- Glow Effect --}}
                    <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition duration-500"></div>

                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-ml font-semibold uppercase tracking-wide text-indigo-100">
                                District
                            </h3>
                            <p class="text-3xl font-bold mt-2">
                                {{ $distCount }}
                            </p>
                        </div>

                        <div class="bg-white/20 p-4 rounded-xl backdrop-blur-md group-hover:scale-110 transition">
                            <i class="fas fa-map-marker-alt text-2xl px-2"></i>
                        </div>
                    </div>

                    <div class="mt-6 text-xs text-indigo-200 tracking-wide">
                        All districts mapped under AI Training
                    </div>
                </div>
            </a>

            {{-- Coordinator --}}
            @if(Auth::user()->role_id != 1)
                <a href="{{ route('coordinator.view') }}">
                    <div class="group relative overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-900 
                                                        text-white p-6 rounded-2xl shadow-xl transition-all duration-500 
                                                        hover:-translate-y-3 hover:shadow-2xl">

                        <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition duration-500"></div>

                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-ml font-semibold uppercase tracking-wide text-emerald-100">
                                    Coordinator
                                </h3>
                                <p class="text-3xl font-bold mt-2">
                                    {{ $coordinatorCount }}
                                </p>
                            </div>

                            <div class="bg-white/20 p-4 rounded-xl backdrop-blur-md group-hover:scale-110 transition">
                                <i class="fas fa-users text-2xl"></i>
                            </div>
                        </div>

                        <div class="mt-6 text-xs text-emerald-200 tracking-wide">
                            District-level training coordinators assigned
                        </div>
                    </div>
                </a>
            @endif

            {{-- Officials --}}
            <a href="{{ route('official.view') }}">
                <div class="group relative overflow-hidden bg-gradient-to-br from-red-300 to-red-900 
                                                    text-white p-6 rounded-2xl shadow-xl transition-all duration-500 
                                                    hover:-translate-y-3 hover:shadow-2xl">

                    <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition duration-500"></div>

                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-ml font-semibold uppercase tracking-wide text-blue-100">
                                Participants
                            </h3>
                            <p class="text-3xl font-bold mt-2">
                                {{ $officialCount }}
                            </p>
                        </div>

                        <div class="bg-white/20 p-4 rounded-xl backdrop-blur-md group-hover:scale-110 transition">
                            <i class="fas fa-user-tie text-2xl"></i>
                        </div>
                    </div>

                    <div class="mt-6 text-xs text-yellow-200 tracking-wide">
                        Total district officials enrolled in trainings
                    </div>
                </div>
            </a>

            {{-- uploads --}}
            <a href="">
                <div class="group relative overflow-hidden bg-gradient-to-br from-yellow-500 to-yellow-900 
                                                    text-white p-6 rounded-2xl shadow-xl transition-all duration-500 
                                                    hover:-translate-y-3 hover:shadow-2xl">

                    <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition duration-500"></div>

                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-ml font-semibold uppercase tracking-wide text-blue-100">
                                District Uploads
                            </h3>
                            <p class="text-3xl font-bold mt-2">
                                86
                            </p>
                        </div>

                        <div class="bg-white/20 p-4 rounded-xl backdrop-blur-md group-hover:scale-110 transition">
                            <i class="fas fa-cloud-download-alt text-2xl"></i>
                        </div>
                    </div>

                    <div class="mt-6 text-xs text-yellow-200 tracking-wide">
                        Monitoring training compliance records
                    </div>
                </div>
            </a>
        </div>

        <div class="mt-12 grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- LEFT SIDE - CALENDAR -->
            <div class="lg:col-span-2 bg-white rounded-3xl shadow-xl border border-gray-200 p-6 
                                        hover:shadow-2xl transition duration-500">

                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-calendar-alt text-indigo-600"></i>
                        District Training Calendar
                    </h3>
                </div>
                <div id="trainingCalendar"></div>
            </div>


            <!-- RIGHT SIDE - UPCOMING / SUMMARY PANEL -->
            <div class="space-y-6">

                <!-- Upcoming Trainings Card -->
                <div
                    class="bg-gradient-to-br from-indigo-500 to-indigo-700 text-white rounded-3xl shadow-xl p-6 hover:-translate-y-2 transition duration-500 relative overflow-hidden">

                    <div class="absolute inset-0 bg-white opacity-5"></div>

                    <div class="relative z-10">

                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-sm uppercase tracking-widest text-indigo-200">
                                Upcoming Trainings
                            </h4>

                            <span class="text-xs bg-white/20 px-3 py-1 rounded-full">
                                Next 5 Districts
                            </span>
                        </div>

                        @forelse($upcomingTrainings as $training)
                            <div onclick="highlightTraining('{{ $training->DSM_DSNM }}','{{ $training->DSM_training_date }}')"
                                class="cursor-pointer flex justify-between items-center 
                                    border-b border-white/20 pb-3 mb-3 last:border-none last:mb-0 
                                    hover:bg-white/10 rounded-lg px-3 py-2 transition">

                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 bg-yellow-300 rounded-full animate-pulse"></div>

                                    <span class="font-medium">
                                        {{ $training->DSM_DSNM }}
                                    </span>
                                </div>

                                <span class="text-sm text-indigo-100">
                                    {{ \Carbon\Carbon::parse($training->DSM_training_date)->format('d M Y') }}
                                </span>

                            </div>
                        @empty
                            <div class="text-sm text-indigo-200 text-center py-4">
                                No upcoming trainings scheduled.
                            </div>
                        @endforelse


                    </div>
                </div>

                <!-- Statistics Card -->
                <div class="bg-white rounded-3xl shadow-xl border border-gray-200 p-6 hover:-translate-y-2 transition duration-500">
                    <h4 class="text-sm uppercase tracking-wider text-gray-500">Training Progress ({{ $total }} Districts)</h4>
                    <div class="mt-6 space-y-6">
                        <div>
                            <div class="flex justify-between text-sm">
                                <span>Completed</span>
                                <span class="font-semibold text-green-600">{{ $completed }} ({{ $completedPercent }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2 overflow-hidden">
                                <div class="bg-green-500 h-2 rounded-full transition-all duration-700" style="width: {{ $completedPercent }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm">
                                <span>Ongoing</span>
                                <span class="font-semibold text-yellow-600">{{ $pending }} ({{ $pendingPercent }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2 overflow-hidden">
                                <div class="bg-yellow-500 h-2 rounded-full transition-all duration-700" style="width: {{ $pendingPercent }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm">
                                <span>Upcoming</span>
                                <span class="font-semibold text-red-600">{{ $remaining }} ({{ $remainingPercent }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2 overflow-hidden">
                                <div class="bg-red-500 h-2 rounded-full transition-all duration-700" style="width: {{ $remainingPercent }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>


    </div>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            var calendarEl = document.getElementById('trainingCalendar');

            window.calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 550,
                headerToolbar: {
                    left: 'prev today',
                    center: 'title',
                    right: 'next'
                },
                events: @json($events),

                eventDisplay: 'block',

                eventContent: function (arg) {
                    return {
                        html: `
                                <div class="flex flex-wrap gap-1 mt-1 justify-start">
                                    <div class="w-3 h-3 rounded-full shadow-sm cursor-pointer"
                                    style="background:${arg.event.backgroundColor || arg.event._def.extendedProps.color}">
                                    </div>
                                </div>
                            `
                    };
                },

                eventDidMount: function (info) {
                    info.el.setAttribute('data-district', info.event.title);
                    info.el.setAttribute('data-date', info.event.startStr);
                    info.el.setAttribute('data-id', info.event.extendedProps.district_id);

                    // info.el.setAttribute("title", info.event.title);
                    @if(in_array(Auth::user()->role_id, [1,2]))
                        info.el.style.cursor = "pointer";
                    @else
                        info.el.style.cursor = "default";
                    @endif

                    info.el.addEventListener("click", function () {
                        let districtId = info.event.extendedProps.district_id;

                        @if(in_array(Auth::user()->role_id, [1,2,5]))
                            if (districtId) {
                                window.location.href = `/district/${districtId}/details`;
                            }
                        @else
                            return false;
                        @endif
                    });
                    let tooltip;

                    info.el.addEventListener("mouseenter", function (e) {

                        tooltip = document.createElement("div");
                        tooltip.className = "custom-calendar-tooltip";

                        tooltip.innerHTML = `
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-map-marker-alt text-yellow-300"></i>
                                    <span class="font-medium">${info.event.title}</span>
                                </div>
                            `;

                        document.body.appendChild(tooltip);

                        const rect = info.el.getBoundingClientRect();
                        tooltip.style.left = rect.left + rect.width / 2 + "px";
                        tooltip.style.top = rect.top + window.scrollY + "px";

                        setTimeout(() => {
                            tooltip.style.opacity = "1";
                        }, 10);
                    });

                    info.el.addEventListener("mouseleave", function () {
                        if (tooltip) {
                            tooltip.remove();
                        }
                    });
                }
            });

            calendar.render();
        });

    </script>
    <script>
        function highlightTraining(district, date) {

            calendar.gotoDate(date);

            setTimeout(() => {

                let events = document.querySelectorAll('[data-district]');

                document.querySelectorAll('.highlight-dot')
                    .forEach(e => e.classList.remove('highlight-dot'));

                document.querySelectorAll('.custom-calendar-tooltip')
                    .forEach(e => e.remove());

                events.forEach(el => {
                    if (el.getAttribute('data-district') === district) {

                        let dot = el.querySelector('.w-3');

                        if (dot) {
                            dot.classList.add('highlight-dot');
                        }

                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });

                        let tooltip = document.createElement('div');
                        tooltip.className = "custom-calendar-tooltip";
                        tooltip.innerHTML = `
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-map-marker-alt text-yellow-300"></i>
                                    <span class="font-medium">${district}</span>
                                </div>
                            `;

                        document.body.appendChild(tooltip);

                        const rect = el.getBoundingClientRect();
                        tooltip.style.top = rect.top + window.scrollY + "px";
                        tooltip.style.left = rect.left + rect.width / 2 + "px";

                        setTimeout(() => {
                            tooltip.style.opacity = "1";
                        }, 10);

                        setTimeout(() => {
                            tooltip.remove();
                        }, 2000);
                    }
                });

            }, 300);
        }

    </script>

@endsection