@extends('layout')
@section('title', 'Drop photo')

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
@endsection

@section('content')
<div class="container">
    <div class="card mt-5 p-4">
        <div class="card-body">

            {{-- Judul dan tombol sejajar --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">
                    Tutorial Laravel: Upload Multiple Images using Dropzone.js @ 
                    <a href="https://qadrlabs.com" target="_blank">qadrlabs.com</a>
                </h4>
                <a href="{{ route('user.export.images') }}" class="btn btn-primary">
                    <i class="bi bi-download"></i> Download Excel Pengguna
                </a>
            </div>

            {{-- Form Upload Dropzone --}}
            <form action="{{ route('file.store') }}" method="post" enctype="multipart/form-data" class="dropzone" id="image-upload">
                @csrf
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<script type="text/javascript">
    Dropzone.options.imageUpload = {
        maxFilesize: 2, // MB
        acceptedFiles: ".jpeg,.jpg,.png,.gif",
        success: function(file, response) {
            console.log("Upload sukses:", response);
        },
        error: function(file, response) {
            console.error("Upload gagal:", response);
        }
    };
</script>
@endsection
