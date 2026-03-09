@extends('layouts.app')

@section('title', 'Training Upload Summary')

@section('content')

    <div class="p-6 max-w-8xl mx-auto">

        <h2 class="text-2xl font-semibold text-gray-800 mb-6">
            Training Upload Summary
        </h2>

        <div class="bg-white rounded-xl shadow border overflow-x-auto">
            <table class="min-w-full border scroll">
                <thead class="bg-gray-100 text-sm">
                    <tr>
                        <th class="border px-3 py-2">District</th>
                        <th class="border px-3 py-2">Training Date</th>
                        <th class="border px-3 py-2">Attendance</th>
                        <th class="border px-3 py-2">Photos</th>
                        <th class="border px-3 py-2">Video</th>
                        <th class="border px-3 py-2">Feedback PDF</th>
                        <th class="border px-3 py-2">Feedback Video</th>
                        <th class="border px-3 py-2">Feedback Rating</th>
                        <th class="border px-3 py-2">Survey PDF</th>
                        <th class="border px-3 py-2">Survey Rating</th>
                        <th class="border px-3 py-2">Certificate</th>
                    </tr>
                </thead>

                <tbody class="text-center text-sm">
                    @foreach($summary as $row)
                        @php
                            $allCompleted =
                                $row['attendance'] &&
                                $row['photo'] &&
                                $row['video'] &&
                                $row['feedback_pdf'] &&
                                $row['feedback_video'] &&
                                $row['feedback_rating'] &&
                                $row['survey_pdf'] &&
                                $row['survey_rating'] &&
                                $row['certificate'];
                        @endphp
                        <tr class="hover:bg-gray-50 {{ $allCompleted ? 'bg-green-100 border-l-8 border-green-500' : '' }}">
                            <td class="border px-3 py-2 font-medium">
                                {{ $row['district'] }}
                            </td>
                            <td class="border px-3 py-2">
                                {{ \Carbon\Carbon::parse($row['training_date'])->format('d M Y') }}
                            </td>

                            {{-- Attendance --}}
                            <td class="border px-3 py-2">
                                <span class="cursor-pointer {{ $row['attendance'] ? 'text-green-600' : 'text-red-600' }}"
                                    onclick="loadSummaryUploads('{{ $row['district_id'] }}','training_attendance','Training Attendance')">
                                    <i class="fas {{ $row['attendance'] ? 'fa-check-circle' : 'fa-times-circle' }} text-xl"></i>
                                </span>
                            </td>

                            {{-- Photos --}}
                            <td class="border px-3 py-2">
                                <span class="cursor-pointer {{ $row['photo'] ? 'text-green-600' : 'text-red-600' }}"
                                    onclick="loadSummaryUploads('{{ $row['district_id'] }}','training_photo','Training Photos')">
                                    <i class="fas {{ $row['photo'] ? 'fa-check-circle' : 'fa-times-circle' }} text-xl"></i>
                                </span>
                            </td>

                            {{-- Video --}}
                            <td class="border px-3 py-2">
                                <span class="cursor-pointer {{ $row['video'] ? 'text-green-600' : 'text-red-600' }}"
                                    onclick="loadSummaryUploads('{{ $row['district_id'] }}','training_video','Training Video')">
                                    <i class="fas {{ $row['video'] ? 'fa-check-circle' : 'fa-times-circle' }} text-xl"></i>
                                </span>
                            </td>

                            {{-- Feedback PDF --}}
                            <td class="border px-3 py-2">
                                <span class="cursor-pointer {{ $row['feedback_pdf'] ? 'text-green-600' : 'text-red-600' }}"
                                    onclick="loadSummaryUploads('{{ $row['district_id'] }}','training_feedback','Training Feedback PDF')">
                                    <i
                                        class="fas {{ $row['feedback_pdf'] ? 'fa-check-circle' : 'fa-times-circle' }} text-xl"></i>
                                </span>
                            </td>
                            {{-- Feedback Video --}}
                            <td class="border px-3 py-2">
                                <span class="cursor-pointer {{ $row['feedback_video'] ? 'text-green-600' : 'text-red-600' }}"
                                    onclick="loadSummaryUploads('{{ $row['district_id'] }}','video_feedback','Training Feedback Video')">
                                    <i
                                        class="fas {{ $row['feedback_video'] ? 'fa-check-circle' : 'fa-times-circle' }} text-xl"></i>
                                </span>
                            </td>

                            {{-- Feedback Rating --}}
                            <td class="border px-3 py-2">
                                <a href="{{ route('officials.rating', ['district' => $row['district_id']]) }}"
                                    class="flex flex-col items-center gap-1 hover:underline">
                                    @php
                                        $rating = $row['feedback_rating_count'];
                                        $participants = $row['participants_count'];
                                    @endphp
                                    @if($rating == 0)
                                        <i class="fas fa-times-circle text-red-600 text-xl"></i>
                                    @elseif($rating == $participants && $rating >= 30)
                                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                    @else
                                        <i class="fas fa-clock text-yellow-500 text-xl"></i>
                                    @endif
                                    <span class="text-xs text-gray-500">
                                        ({{ $rating }} / {{ $participants }})
                                    </span>
                                </a>
                            </td>

                            {{-- Survey PDF --}}
                            <td class="border px-3 py-2">
                                <span class="cursor-pointer {{ $row['survey_pdf'] ? 'text-green-600' : 'text-red-600' }}"
                                    onclick="loadSummaryUploads('{{ $row['district_id'] }}','training_survey','Training Survey')">
                                    <i class="fas {{ $row['survey_pdf'] ? 'fa-check-circle' : 'fa-times-circle' }} text-xl"></i>
                                </span>
                            </td>

                            {{-- Survey Rating --}}
                            <td class="border px-3 py-2">
                                <a href="{{ route('officials.rating', ['district' => $row['district_id']]) }}"
                                    class="flex flex-col items-center gap-1 hover:underline">
                                    @php
                                        $rating = $row['feedback_rating_count'];
                                        $participants = $row['participants_count'];
                                    @endphp
                                    @if($rating == 0)
                                        <i class="fas fa-times-circle text-red-600 text-xl"></i>
                                    @elseif($rating == $participants && $rating >= 30)
                                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                    @else
                                        <i class="fas fa-clock text-yellow-500 text-xl"></i>
                                    @endif
                                    <span class="text-xs text-gray-500">
                                        ({{ $rating }} / {{ $participants }})
                                    </span>
                                </a>
                            </td>

                            {{-- Certificate --}}
                            <td class="border px-3 py-2">
                                <span class="cursor-pointer {{ $row['certificate'] ? 'text-green-600' : 'text-red-600' }}"
                                    onclick="loadSummaryUploads('{{ $row['district_id'] }}','training_completion_certificate','Completion Certificate')">
                                    <i
                                        class="fas {{ $row['certificate'] ? 'fa-check-circle' : 'fa-times-circle' }} text-xl"></i>
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="modal fade" id="uploadViewerModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="uploadViewerTitle"></h5>
                            <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div id="uploadList" class="list-group"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function loadSummaryUploads(districtId, type, title) {
        let url = `/district_${districtId}-uploads-${type}`;
        fetch(url)
            .then(res => res.json())
            .then(files => {
                document.getElementById('uploadViewerTitle').innerText = title;
                const list = document.getElementById('uploadList');
                list.innerHTML = '';
                if (!files.length) {
                    list.innerHTML = `
                <div class="text-center text-gray-500 py-4">
                    No files uploaded
                </div>`;
                    var modal = new bootstrap.Modal(document.getElementById('uploadViewerModal'));
                    modal.show();
                    return;
                }
                files.forEach(file => {
                    list.innerHTML += `
                    <a href="/preview-files?path=${encodeURIComponent(file.file_path)}"
                        target="_blank"
                        class="list-group-item list-group-item-action">
                        <i class="fas fa-eye mr-2 text-primary"></i>
                        Uploaded on ${new Date(file.created_at).toLocaleDateString()}
                    </a>
                `;
                });
                var modal = new bootstrap.Modal(document.getElementById('uploadViewerModal'));
                modal.show();
            })
            .catch(err => {
                console.error(err);
                alert('Unable to load uploads');
            });
    }
</script>