\@extends('layouts.app')

@section('content')
    <div class="card mt-5 mx-auto w-75">
        <div class="card-header">
            <h1>Edit Buku</h1>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label">Judul Buku</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $book->title) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="writer" class="form-label">Penulis</label>
                        <input type="text" name="writer" id="writer" class="form-control" value="{{ old('writer', $book->writer) }}" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="publisher" class="form-label">Penerbit</label>
                        <input type="text" name="publisher" id="publisher" class="form-control" value="{{ old('publisher', $book->publisher) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="price" class="form-label">Harga</label>
                        <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $book->price) }}" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="release_date" class="form-label">Tanggal Terbit</label>
                        <input type="date" name="release_date" id="release_date" class="form-control" value="{{ old('release_date', $book->release_date) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="page_of_book" class="form-label">Jumlah Halaman</label>
                        <input type="number" name="page_of_book" id="page_of_book" class="form-control" value="{{ old('page_of_book', $book->page_of_book) }}" min="1" step="1" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="book_category_id" class="form-label">Kategori Buku</label>
                        <select name="book_category_id" id="book_category_id" class="form-select" required>
                            @foreach ($bookCategory as $category)
                                <option value="{{ $category->id }}" @selected(old('book_category_id', $book->book_category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="language" class="form-label">Bahasa</label>
                        <select name="language" id="language" class="form-select" required>
                            @foreach (['Indonesian', 'English', 'Arabic'] as $language)
                                <option value="{{ $language }}" @selected(old('language', $book->language) === $language)>
                                    {{ $language }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="cover" class="form-label">Sampul Buku (opsional)</label>
                    <div class="mb-2">
                        <img src="{{ asset($book->cover) }}" alt="Sampul {{ $book->title }}" width="100">
                    </div>
                    <input type="file" name="cover" id="cover" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <div id="description"></div>
                    <input type="hidden" name="description" id="description-input">
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/dompurify/3.0.8/purify.min.js"></script>i


    <script>
        const quill = new Quill('#description', {
            theme: 'snow'
        });
        const initialDescription = {{ Illuminate\Support\Js::from(old('description', $book->description)) }};

        quill.clipboard.dangerouslyPasteHTML(initialDescription);

        const descriptionInput = document.getElementById('description-input');
        descriptionInput.value = quill.root.innerHTML;
        quill.on('text-change', function() {
            descriptionInput.value = quill.root.innerHTML;
        });
    </script>
@endpush