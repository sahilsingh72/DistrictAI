<aside class="fixed lg:static top-0 left-0 z-40 h-screen overflow-y-auto scroll-smooth bg-indigo-50 border-r border-gray-200 transform transition-all duration-300 -translate-x-full lg:translate-x-0" :class="{'translate-x-0': sidebarOpen,'w-64': !collapsed, 'w-20': collapsed}">
    <div class="flex items-center justify-between pt-4 pl-3 h-8">
        <span x-show="!collapsed" x-transition class="text-indigo-400 font-bold text-2xl whitespace-nowrap"><strong style="color:green">DistrictAI</strong> |
            OCAC</span>

        <img x-show="collapsed" x-transition src="{{ asset('assets/images/DistrictAI-logo.png') }}"
            class="h-12 object-contain" alt="OdishaAI">
    </div>

    <nav class="mt-6 space-y-1 px-2">
        <a href="{{ route('dashboard') }}">
            <button
                class="w-full flex items-center justify-between px-4 py-3 rounded {{ request()->routeIs('dashboard') ? 'bg-indigo-200 text-indigo-900 font-semibold' : 'text-gray-700 hover:bg-indigo-100' }}">
                <div class="flex items-center gap-3" :class="collapsed ? 'justify-center w-full' : ''">
                    <i class="fas fa-tachometer-alt"></i>
                    <span x-show="!collapsed">Dashboard</span>
                </div>
            </button>
        </a>

        {{-- District Menu --}}
        <div x-data="{ open: {{ request()->routeIs('district.*') ? 'true' : 'false' }} }" class="space-y-1">

            <button @click="open = !open"
                class="w-full flex items-center justify-between px-4 py-3 rounded {{ request()->routeIs('district.*') ? 'bg-indigo-200 text-indigo-900 font-semibold' : 'text-gray-700 hover:bg-indigo-100' }}">
                <div class="flex items-center gap-3" :class="collapsed ? 'justify-center w-full' : ''">
                    <i class="fas fa-map-marker-alt"></i>
                    <span x-show="!collapsed">District</span>
                </div>
                <svg x-show="!collapsed" :class="open ? 'rotate-90' : ''"
                    class="w-4 h-4 transition-transform duration-200 text-gray-500" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <div x-show="open" x-collapse class="space-y-1"
                :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                <a href="{{ route('district.view') }}"
                    class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('district.*') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                    :class="collapsed ? 'justify-center' : ''">
                    <i class="fas fa-th-large"></i>
                    <span x-show="!collapsed">View District</span>
                </a>
            </div>
        </div>

        {{-- program team Menu --}}
        @if(Auth::user()->role_id == 2 || Auth::user()->role_id == 3 || Auth::user()->role_id == 5)
            <div x-data="{ open: {{ request()->routeIs('coordinator.*', 'trainer.*') ? 'true' : 'false' }} }" class="space-y-1">

                <button @click="open = !open"
                    class="w-full flex items-center justify-between px-4 py-3 rounded {{ request()->routeIs('coordinator.*', 'trainer.*') ? 'bg-indigo-200 text-indigo-900 font-semibold' : 'text-gray-700 hover:bg-indigo-100' }}">
                    <div class="flex items-center gap-3" :class="collapsed ? 'justify-center w-full' : ''">
                        <i class="fas fa-user-friends"></i>
                        <span x-show="!collapsed">Program Team</span>
                    </div>
                    <svg x-show="!collapsed" :class="open ? 'rotate-90' : ''"
                        class="w-4 h-4 transition-transform duration-200 text-gray-500" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
                @if(Auth::user()->role_id == 3)
                    <div x-show="open" x-collapse class="space-y-1"
                        :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                        <a href="{{ route('coordinator.add') }}"
                            class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('coordinator.*') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                            :class="collapsed ? 'justify-center' : ''">
                            <i class="fas fa-user-plus"></i>
                            <span x-show="!collapsed">Add Coordinator</span>
                        </a>
                    </div>
                @endif
                @if(Auth::user()->role_id == 2 || Auth::user()->role_id == 5)
                    <div x-show="open" x-collapse class="space-y-1"
                        :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                        <a href="{{ route('coordinator.view') }}"
                            class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('coordinator.*') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                            :class="collapsed ? 'justify-center' : ''">
                            <i class="fas fa-users-cog"></i>
                            <span x-show="!collapsed">Coordinators</span>
                        </a>
                    </div>
                @endif
                @if(Auth::user()->role_id == 2 || Auth::user()->role_id == 5)
                    <div x-show="open" x-collapse class="space-y-1"
                        :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                        <a href="{{ route('trainer.view') }}"
                            class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('trainer.*') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                            :class="collapsed ? 'justify-center' : ''">
                            <i class="fas fa-users"></i>
                            <span x-show="!collapsed">Trainers</span>
                        </a>
                    </div>
                @endif
            </div>
        @endif
        {{-- Training Officials Menu --}}
        @if(Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 3 || Auth::user()->role_id == 5)
            <div x-data="{ open: {{ request()->routeIs('official.*') ? 'true' : 'false' }} }" class="space-y-1">

                <button @click="open = !open"
                    class="w-full flex items-center justify-between px-4 py-3 rounded {{ request()->routeIs('official.*') ? 'bg-indigo-200 text-indigo-900 font-semibold' : 'text-gray-700 hover:bg-indigo-100' }}">
                    <div class="flex items-center gap-3" :class="collapsed ? 'justify-center w-full' : ''">
                        <i class="fas fa-user-tie"></i>
                        <span x-show="!collapsed">Training Participants</span>
                    </div>
                    <svg x-show="!collapsed" :class="open ? 'rotate-90' : ''"
                        class="w-4 h-4 transition-transform duration-200 text-gray-500" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
                @if(Auth::user()->role_id == 3)
                    <div x-show="open" x-collapse class="space-y-1"
                        :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                        <a href="{{ route('official.add') }}"
                            class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('official.add') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                            :class="collapsed ? 'justify-center' : ''">
                            <i class="fas fa-user-plus"></i>
                            <span x-show="!collapsed">Add Participants</span>
                        </a>
                    </div>
                @endif
                @if(Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 3 || Auth::user()->role_id == 5)
                    <div x-show="open" x-collapse class="space-y-1"
                        :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                        <a href="{{ route('official.view') }}"
                            class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('official.view') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                            :class="collapsed ? 'justify-center' : ''">
                            <i class="fas fa-users"></i>
                            <span x-show="!collapsed">View Participants</span>
                        </a>
                    </div>
                @endif
            </div>
        @endif

        {{-- Upload --}}
        <div x-data="{ open: {{ request()->routeIs('uploads.*', 'feedback.*', 'attendance.*', 'training_evidence.*', 'survey.*') ? 'true' : 'false' }} }" class="space-y-1">

            <button @click="open = !open"
                class="w-full flex items-center justify-between px-4 py-3 rounded {{ request()->routeIs('uploads.*', 'feedback.*', 'attendance.*', 'training_evidence.*', 'survey.*') ? 'bg-indigo-200 text-indigo-900 font-semibold' : 'text-gray-700 hover:bg-indigo-100' }}">
                <div class="flex items-center gap-3" :class="collapsed ? 'justify-center w-full' : ''">
                    <i class="fas fa-upload"></i>
                    <span x-show="!collapsed">Uploads</span>
                </div>
                <svg x-show="!collapsed" :class="open ? 'rotate-90' : ''" class="w-4 h-4 transition-transform duration-200 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <div x-show="open" x-collapse class="space-y-1"
                :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                <a 
                    @if(Auth::user()->role_id == 3)
                        href="{{ route('attendance.uploadattendance') }}"
                    @else
                        href="{{ route('attendance.viewattendance') }}"
                    @endif
                    class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('attendance.*') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                    :class="collapsed ? 'justify-center' : ''">
                    <i class="fas fa-user-check"></i>
                    <span x-show="!collapsed">Attendance</span>
                </a>
            </div>
            <div x-show="open" x-collapse class="space-y-1"
                :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                <a 
                    @if(Auth::user()->role_id == 3)
                        href="{{ route('training_evidence.uploadtrainingphoto') }}"
                    @else
                        href="{{ route('training_evidence.viewtrainingphoto') }}"
                    @endif
                    class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('training_evidence.viewtrainingphoto', 'training_evidence.uploadtrainingphoto') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                    :class="collapsed ? 'justify-center' : ''">
                    <i class="fas fa-photo-video"></i>
                    <span x-show="!collapsed">Training Photos</span>
                </a>
            </div>
            <div x-show="open" x-collapse class="space-y-1"
                :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                <a 
                    @if(Auth::user()->role_id == 3)
                        href="{{ route('training_evidence.uploadtrainingvideo') }}"
                    @else
                        href="{{ route('training_evidence.viewtrainingvideo') }}"
                    @endif
                    class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('training_evidence.viewtrainingvideo', 'training_evidence.uploadtrainingvideo') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                    :class="collapsed ? 'justify-center' : ''">
                    <i class="fas fa-video"></i>
                    <span x-show="!collapsed">Training Videos</span>
                </a>
            </div>
            <div x-show="open" x-collapse class="space-y-1"
                :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                <a 
                    @if(Auth::user()->role_id == 3)
                        href="{{ route('feedback.uploadfeedback') }}"
                    @else
                        href="{{ route('feedback.viewfeedback') }}"
                    @endif
                    class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('feedback.uploadfeedback', 'feedback.viewfeedback') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                    :class="collapsed ? 'justify-center' : ''">
                    <i class="fas fa-edit"></i>
                    <span x-show="!collapsed">Feedback</span>
                </a>
            </div>
            <div x-show="open" x-collapse class="space-y-1"
                :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                <a 
                    @if(Auth::user()->role_id == 3)
                        href="{{ route('feedback.uploadfeedbackvideo') }}"
                    @else
                        href="{{ route('feedback.viewfeedbackvideo') }}"
                    @endif
                    class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('feedback.viewfeedbackvideo', 'feedback.uploadfeedbackvideo') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                    :class="collapsed ? 'justify-center' : ''">
                    <i class="fas fa-play-circle"></i>
                    <span x-show="!collapsed">Feedback Video</span>
                </a>
            </div>
            <div x-show="open" x-collapse class="space-y-1"
                :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                <a 
                    @if(Auth::user()->role_id == 3)
                        href="{{ route('survey.uploadsurvey') }}"
                    @else
                        href="{{ route('survey.viewsurvey') }}"
                    @endif
                    class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('survey.viewsurvey', 'survey.uploadsurvey') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                    :class="collapsed ? 'justify-center' : ''">
                    <i class="fas fa-poll"></i>
                    <span x-show="!collapsed">Training Survey</span>
                </a>
            </div>
            <div x-show="open" x-collapse class="space-y-1"
                :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                <a 
                    @if(Auth::user()->role_id == 3)
                        href="{{ route('training_evidence.uploadtrainingcompletion') }}"
                    @else
                        href="{{ route('training_evidence.viewtrainingcompletion') }}"
                    @endif
                    class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('training_evidence.viewtrainingcompletion', 'training_evidence.uploadtrainingcompletion') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                    :class="collapsed ? 'justify-center' : ''">
                    <i class="fas fa-award"></i>
                    <span x-show="!collapsed">Training Completion</span>
                </a>
            </div>
        </div>

        {{-- Training Analytics --}}
        @if(Auth::user()->role_id == 2 || Auth::user()->role_id == 3 || Auth::user()->role_id == 5 || Auth::user()->role_id == 1)
            <div x-data="{ open: {{ request()->routeIs('officials.rating', 'ratings.feedback.form', 'ratings.survey.form', 'analytics.report') ? 'true' : 'false' }} }" class="space-y-1">

                <button @click="open = !open"
                    class="w-full flex items-center justify-between px-4 py-3 rounded {{ request()->routeIs('officials.rating', 'ratings.feedback.form', 'ratings.survey.form', 'analytics.report') ? 'bg-indigo-200 text-indigo-900 font-semibold' : 'text-gray-700 hover:bg-indigo-100' }}">
                    <div class="flex items-center gap-3" :class="collapsed ? 'justify-center w-full' : ''">
                        <i class="fas fa-chart-line"></i>
                        <span x-show="!collapsed">Training Analytics</span>
                    </div>
                    <svg x-show="!collapsed" :class="open ? 'rotate-90' : ''" class="w-4 h-4 transition-transform duration-200 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                @if(Auth::user()->role_id == 2 || Auth::user()->role_id == 3 || Auth::user()->role_id == 5)
                    <div x-show="open" x-collapse class="space-y-1"
                        :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                        <a href="{{ route('officials.rating') }}"
                            class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('officials.rating', 'ratings.feedback.form', 'ratings.survey.form') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                            :class="collapsed ? 'justify-center' : ''">
                            <i class="fas fa-star nav-icon"></i>
                            <span x-show="!collapsed">Feedback & Survey Ratings</span>
                        </a>
                    </div>
                @endif
                @if(Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 5)
                    <div x-show="open" x-collapse class="space-y-1"
                        :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                        <a href="{{ route(name: 'analytics.report') }}"
                            class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('analytics.report') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                            :class="collapsed ? 'justify-center' : ''">
                            <i class="fas fa-chart-bar nav-icon"></i>
                            <span x-show="!collapsed">Analytics Report</span>
                        </a>
                    </div>
                @endif
            </div>
        @endif

        {{-- Training Summary --}}
        @if(Auth::user()->role_id == 2 || Auth::user()->role_id == 5)
            <a href="{{ route('training.summary') }}">
                <button
                    class="w-full flex items-center justify-between px-4 py-3 rounded {{ request()->routeIs('training.summary') ? 'bg-indigo-200 text-indigo-900 font-semibold' : 'text-gray-700 hover:bg-indigo-100' }}">
                    <div class="flex items-center gap-3" :class="collapsed ? 'justify-center w-full' : ''">
                        <i class="fas fa-tasks"></i>
                        <span x-show="!collapsed">Training Summary</span>
                    </div>
                </button>
            </a>
        @endif

        {{-- Bills --}}
        @if(Auth::user()->role_id == 2 || Auth::user()->role_id == 3 || Auth::user()->role_id == 5)
            <div x-data="{ open: {{ request()->routeIs('bills.uploadfoodbills', 'bills.viewfoodbills', 'bills.uploadbannerbills', 'bills.viewbannerbills') ? 'true' : 'false' }} }" class="space-y-1">

                <button @click="open = !open"
                    class="w-full flex items-center justify-between px-4 py-3 rounded {{ request()->routeIs('bills.uploadfoodbills', 'bills.viewfoodbills', 'bills.uploadbannerbills', 'bills.viewbannerbills') ? 'bg-indigo-200 text-indigo-900 font-semibold' : 'text-gray-700 hover:bg-indigo-100' }}">
                    <div class="flex items-center gap-3" :class="collapsed ? 'justify-center w-full' : ''">
                        <i class="fas fa-file-invoice-dollar"></i>
                        <span x-show="!collapsed">Finance & Bills</span>
                    </div>
                    <svg x-show="!collapsed" :class="open ? 'rotate-90' : ''" class="w-4 h-4 transition-transform duration-200 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                <div x-show="open" x-collapse class="space-y-1"
                    :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                    <a 
                        @if(Auth::user()->role_id == 3)
                            href="{{ route('bills.uploadfoodbills') }}"
                        @else
                            href="{{ route('bills.viewfoodbills') }}"
                        @endif
                        class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('bills.uploadfoodbills', 'bills.viewfoodbills') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                        :class="collapsed ? 'justify-center' : ''">
                        <i class="fas fa-utensils nav-icon"></i>
                        <span x-show="!collapsed">Food Bills</span>
                    </a>
                </div>
                <div x-show="open" x-collapse class="space-y-1"
                    :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                    <a 
                        @if(Auth::user()->role_id == 3)
                            href="{{ route('bills.uploadbannerbills') }}"
                        @else
                            href="{{ route('bills.viewbannerbills') }}"
                        @endif
                        class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('bills.uploadbannerbills', 'bills.viewbannerbills') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                        :class="collapsed ? 'justify-center' : ''">
                        <i class="fas fa-print nav-icon"></i>
                        <span x-show="!collapsed">Banner and AIRmap Bills</span>
                    </a>
                </div>
            </div>
        @endif

        {{-- setting --}}
        <div x-data="{ open: {{ request()->routeIs('profile.*', 'register') ? 'true' : 'false' }} }" class="space-y-1">

            <button @click="open = !open"
                class="w-full flex items-center justify-between px-4 py-3 rounded {{ request()->routeIs('profile.*', 'register') ? 'bg-indigo-200 text-indigo-900 font-semibold' : 'text-gray-700 hover:bg-indigo-100' }}">
                <div class="flex items-center gap-3" :class="collapsed ? 'justify-center w-full' : ''">
                    <i class="fas fa-cog"></i>
                    <span x-show="!collapsed">Setting</span>
                </div>
                <svg x-show="!collapsed" :class="open ? 'rotate-90' : ''" class="w-4 h-4 transition-transform duration-200 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <div x-show="open" x-collapse class="space-y-1"
                :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                <a href="{{ route('profile.edit') }}"
                    class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('profile.edit') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                    :class="collapsed ? 'justify-center' : ''">
                    <i class="fas fa-address-card nav-icon"></i>
                    <span x-show="!collapsed">Profile</span>
                </a>
            </div>
            @if(Auth::user()->id == 31)
                <div x-show="open" x-collapse class="space-y-1"
                    :class="collapsed ? 'ml-0' : 'ml-5 pl-3 border-indigo-200'">
                    <a href="{{ route('register') }}"
                        class="transition-all duration-200 ease-in-out hover:translate-x-1 flex items-center gap-3 px-4 py-2 rounded text-sm {{ request()->routeIs('register') ? 'bg-indigo-100 font-semibold' : 'text-gray-600 hover:bg-indigo-100' }}"
                        :class="collapsed ? 'justify-center' : ''">
                        <i class="fas fa-user-plus nav-icon"></i>
                        <span x-show="!collapsed">Create User</span>
                    </a>
                </div>
            @endif
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();"
                class="w-full flex items-center justify-between px-4 py-3 mt-1 rounded hover:bg-red-500/20 text-red-600">
                <div class="flex items-center gap-3" :class="collapsed ? 'justify-center w-full' : ''">
                    <i class="fas fa-sign-out-alt"></i>
                    <span x-show="!collapsed">Logout</span>
                </div>
            </button>
        </form>
    </nav>
</aside>