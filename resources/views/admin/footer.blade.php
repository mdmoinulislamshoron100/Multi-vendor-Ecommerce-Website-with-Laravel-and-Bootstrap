@extends('admin.layout.app')

@section('title')
    AuroShop-admin-footer
@endsection


@section('main-content') 

<main>
    <div class="container-fluid px-4">

        <h2 class="my-4">Footer</h2>

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Footer</h5>
            </div>

            <div class="card-body">

    <form action="{{ route('footer.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Current Image</label>
                    <div>
                        @if($footer->image && Storage::disk('public')->exists($footer->image))
                            <img src="{{ asset('storage/' . $footer->image) }}" id="preview-image" alt="Footer Image" class="img-fluid rounded" style="max-height:200px;">
                        @else
                            <img src="{{asset('icon/brandicon1.png')}}" id="preview-image" alt="No Image" class="img-fluid rounded">
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Change Image</label>
                    <input type="file"
                           class="form-control @error('image') is-invalid @enderror"
                           id="footer_image"
                           name="image"
                           accept="image/*">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Max: 2MB. Allowed: jpg, jpeg, png, webp.</small>
                </div>
            </div>


            <div class="col-md-8">
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input id="title" name="title" type="text"
                           class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $footer->title) }}" maxlength="100">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $footer->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="phone1" class="form-label">Phone 1</label>
                        <input id="phone1" name="phone1" type="text"
                               class="form-control @error('phone1') is-invalid @enderror"
                               value="{{ old('phone1', $footer->phone1) }}" maxlength="20">
                        @error('phone1') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="phone2" class="form-label">Phone 2</label>
                        <input id="phone2" name="phone2" type="text"
                               class="form-control @error('phone2') is-invalid @enderror"
                               value="{{ old('phone2', $footer->phone2) }}" maxlength="20">
                        @error('phone2') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Contact Email</label>
                    <input id="email" name="email" type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $footer->email) }}" maxlength="100">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="location" class="form-label">Location</label>
                    <input id="location" name="location" type="text"
                           class="form-control @error('location') is-invalid @enderror"
                           value="{{ old('location', $footer->location) }}" maxlength="255">
                    @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <h6>Social Links</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="facebook" class="form-label">Facebook</label>
                        <input id="facebook" name="facebook" type="url"
                               class="form-control @error('facebook') is-invalid @enderror"
                               value="{{ old('facebook', $footer->facebook) }}">
                        @error('facebook') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="whatsapp" class="form-label">WhatsApp</label>
                        <input id="whatsapp" name="whatsapp" type="url"
                               class="form-control @error('whatsapp') is-invalid @enderror"
                               value="{{ old('whatsapp', $footer->whatsapp) }}">
                        @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="twitter" class="form-label">Twitter</label>
                        <input id="twitter" name="twitter" type="url"
                               class="form-control @error('twitter') is-invalid @enderror"
                               value="{{ old('twitter', $footer->twitter) }}">
                        @error('twitter') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="instagram" class="form-label">Instagram</label>
                        <input id="instagram" name="instagram" type="url"
                               class="form-control @error('instagram') is-invalid @enderror"
                               value="{{ old('instagram', $footer->instagram) }}">
                        @error('instagram') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="youtube" class="form-label">YouTube</label>
                        <input id="youtube" name="youtube" type="url"
                               class="form-control @error('youtube') is-invalid @enderror"
                               value="{{ old('youtube', $footer->youtube) }}">
                        @error('youtube') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </div>
    </form>

            </div>
        </div>
    </div>
</main>

@endsection


@push('script')
    <script>
        $('#footer_image').change(function() {
            let reader = new FileReader();
            reader.onload = (e) => {
                $('#preview-image').attr('src', e.target.result);
            }
            reader.readAsDataURL(this.files[0]);
        });
    </script>
@endpush