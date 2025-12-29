@extends('admin.layout')

@section('content')
    <div class="container mt-4">
        <h2><i class="bi bi-plus-circle me-2"></i> Add New User</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> Please correct the following errors:<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.usersinfo.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- User Blocks Container --}}
            <div id="user-fields-wrapper">
                <div class="user-block border rounded p-3 mb-3 position-relative">
                    {{-- Title --}}
                    <div class="mb-3">
                        <label class="form-label">User Title</label>
                        <input type="text" name="title[]" class="form-control" placeholder="Enter title" required>
                    </div>

                    {{-- Image --}}
                    <div class="mb-3">
                        <label class="form-label">User Image</label>
                        <input type="file" name="image[]" class="form-control">
                    </div>

                    {{-- Points Group --}}
                    <div class="points-group">
                        <div class="mb-3">
                            <label class="form-label">Initial Points</label>
                            <input type="text" name="points[]" class="form-control" placeholder="Enter points" required>
                        </div>

                        {{-- Extra Points Container --}}
                        <div class="extra-points-container"></div>

                        {{-- Add More Points Button --}}
                        <button type="button" class="btn btn-outline-primary btn-sm add-more-points mb-3">
                            <i class="bi bi-plus-circle-dotted me-1"></i> Add More Points
                        </button>
                    </div>


                    {{-- Extra Points Field --}}
                    <div class="mb-3 extra-points-div" style="display: none;">
                        <label class="form-label">Extra Points</label>
                        <input type="text" name="extra_points[]" class="form-control" placeholder="Enter extra points">
                    </div>

                    {{-- Remove Button (except first block) --}}
                    <button type="button"
                        class="btn btn-danger btn-sm remove-user-btn position-absolute top-0 end-0 m-2 d-none">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </div>
            </div>

            {{-- Add New User Block --}}
            <div class="mb-3">
                <button type="button" class="btn btn-outline-info" onclick="addNewUserBlock()">
                    <i class="bi bi-person-plus-fill me-1"></i> Add Another User
                </button>
            </div>


            {{-- Submit --}}
            <div class="mb-3">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i> Submit
                </button>
                <a href="{{ route('admin.usersinfo.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>

    {{-- JavaScript --}}
    <script>
        function addNewUserBlock() {
            const wrapper = document.getElementById('user-fields-wrapper');
            const original = document.querySelector('.user-block');
            const clone = original.cloneNode(true);
            const index = wrapper.querySelectorAll('.user-block').length;

            // Clear inputs
            clone.querySelectorAll('input').forEach(input => input.value = '');
            clone.querySelector('.extra-points-container').innerHTML = '';

            // Assign unique names
            clone.querySelector('input[name^="title"]').name = `title[${index}]`;
            clone.querySelector('input[name^="image"]').name = `image[${index}]`;
            clone.querySelector('input[name^="points"]').name = `points[${index}]`;

            // Mark index for extra points
            clone.setAttribute('data-user-index', index);

            // Show remove button
            clone.querySelector('.remove-user-btn').classList.remove('d-none');

            wrapper.appendChild(clone);
        }

        document.getElementById('user-fields-wrapper').addEventListener('click', function (e) {
            // Add Extra Point
            if (e.target.closest('.add-more-points')) {
                const userBlock = e.target.closest('.user-block');
                const container = userBlock.querySelector('.extra-points-container');
                const index = userBlock.getAttribute('data-user-index') ?? 0;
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

            // Remove User Block
            if (e.target.closest('.remove-user-btn')) {
                e.target.closest('.user-block').remove();
            }
        });

        // Add first block on page load
        document.addEventListener('DOMContentLoaded', () => {
            if (!document.querySelector('.user-block')) {
                addNewUserBlock();
            }
        });
    </script>



@endsection