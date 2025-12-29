@extends('admin.layout')

@section('content')
    <div class="container mt-4">
        <h2><i class="bi bi-person-lines-fill me-2"></i>User Info</h2>

        <a href="{{ route('admin.usersinfo.create') }}" class="btn btn-success mb-3">
            <i class="bi bi-plus-circle me-1"></i> Add User
        </a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Points</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $group)
                    @if(is_array($group->decoded_data))
                        @foreach($group->decoded_data as $user)
                            <tr>
                                <td>
                                    @if(!empty($user['image']))
                                        <img src="{{ asset('uploads/user_images/' . $user['image']) }}" width="60"
                                            class="img-thumbnail zoomable-image" data-bs-toggle="modal" data-bs-target="#imageZoomModal"
                                            data-img="{{ asset('uploads/user_images/' . $user['image']) }}">
                                    @else
                                        <span class="text-muted">No image</span>
                                    @endif
                                </td>

                                <td>{{ $user['title'] ?? 'N/A' }}</td>
                                <td>
                                    @php
                                        $initial = $user['initial_points'] ?? '';
                                        $extras = $user['extra_points'] ?? [];

                                        echo trim($initial);
                                        if (is_array($extras) && count($extras)) {
                                            echo ' , ' . implode(' , ', array_map('trim', $extras));
                                        }
                                    @endphp
                                </td>
                                <td>
                                    <a href="{{ route('admin.usersinfo.edit', $group->id) }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.usersinfo.destroy', $group->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                    @endif
                @endforeach
                <!-- Zoom Modal (Medium Size) -->
                <div class="modal fade" id="imageZoomModal" tabindex="-1" aria-labelledby="zoomLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
                        <div class="modal-content border-0 shadow-lg">
                            <div class="modal-body p-0 text-center">
                                <img id="zoomedImage" src="" class="img-fluid rounded-3" style="max-height: 450px;">
                            </div>
                        </div>
                    </div>
                </div>

            </tbody>
        </table>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const zoomModal = document.getElementById('imageZoomModal');
            zoomModal.addEventListener('show.bs.modal', function (event) {
                const image = event.relatedTarget;
                const imageUrl = image.getAttribute('data-img');
                document.getElementById('zoomedImage').src = imageUrl;
            });
        });
    </script>
@endsection