@extends('admin.layout')

@section('content')
    <div class="container mt-4">
        <h2><i class="bi bi-pencil-square me-2"></i> Edit User Info</h2>

        <form action="{{ route('admin.usersinfo.update', $userInfo->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div id="user-fields-wrapper">
                @foreach($userInfo->data as $index => $user)
                    <div class="user-block border rounded p-3 mb-3 position-relative" data-user-index="{{ $index }}">
                        {{-- Title --}}
                        <div class="mb-3">
                            <label class="form-label">User Title</label>
                            <input type="text" name="title[{{ $index }}]" class="form-control" value="{{ $user['title'] }}">
                        </div>

                        {{-- Image --}}
                        <div class="mb-3">
                            <label class="form-label">Current Image</label><br>
                            @if(!empty($user['image']))
                                <img src="{{ asset('uploads/user_images/' . $user['image']) }}" width="80">
                            @else
                                <span class="text-muted">No image</span>
                            @endif
                            {{-- Keep old image name --}}
                            <input type="hidden" name="old_image[{{ $index }}]" value="{{ $user['image'] }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Replace Image</label>
                            <input type="file" name="image[{{ $index }}]" class="form-control">
                        </div>


                        {{-- Initial Points --}}
                        <div class="mb-3">
                            <label class="form-label">Initial Points</label>
                            <input type="text" name="points[{{ $index }}]" class="form-control"
                                value="{{ $user['initial_points'] ?? '' }}">
                        </div>

                        {{-- Extra Points --}}
                        <div class="extra-points-container">
                            @if(isset($user['extra_points']) && is_array($user['extra_points']))
                                @foreach($user['extra_points'] as $i => $point)
                                    <div class="mb-3 extra-point-field d-flex gap-2 align-items-center">
                                        <div class="flex-grow-1">
                                            <label class="form-label">Extra Points {{ $i + 1 }}</label>
                                            <input type="text" name="extra_points[{{ $index }}][]" class="form-control"
                                                value="{{ $point }}">
                                        </div>
                                        <button type="button" class="btn btn-sm btn-danger remove-extra-point">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <button type="button" class="btn btn-outline-primary btn-sm add-more-points mb-3">
                            <i class="bi bi-plus-circle-dotted me-1"></i> Add More Points
                        </button>
                    </div>
                @endforeach
            </div>

            <div class="mb-3">
                <button type="submit" class="btn btn-success">Save Changes</button>
                <a href="{{ route('admin.usersinfo.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>

    {{-- JavaScript (same as create) --}}
    <script>
        document.getElementById('user-fields-wrapper').addEventListener('click', function (e) {
            // Add Extra Point
            if (e.target.closest('.add-more-points')) {
                const userBlock = e.target.closest('.user-block');
                const container = userBlock.querySelector('.extra-points-container');
                const index = userBlock.dataset.userIndex;
                const count = container.querySelectorAll('.extra-point-field').length + 1;

                const div = document.createElement('div');
                div.classList.add('mb-3', 'extra-point-field', 'd-flex', 'gap-2', 'align-items-center');
                div.innerHTML = `
                            <div class="flex-grow-1">
                                <label class="form-label">Extra Points ${count}</label>
                                <input type="text" name="extra_points[${index}][]" class="form-control" placeholder="Enter extra points">
                            </div>
                            <button type="button" class="btn btn-sm btn-danger remove-extra-point">
                                <i class="bi bi-x-circle"></i>
                            </button>
                        `;
                container.appendChild(div);
            }

            // Remove Extra Point
            if (e.target.closest('.remove-extra-point')) {
                e.target.closest('.extra-point-field').remove();
            }
        });
    </script>
@endsection