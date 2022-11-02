@extends('layouts.admin')

@section('title', 'Страници')
@section('header_title', 'Страници')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bolder fs-3 mb-1">Редактирай блог пост</span>
            </h3>
        </div>
        <form method="POST" action="{{ route('admin.blog-posts.update', $blogPost->slug) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <div class="d-flex flex-column">
                            <h4 class="mb-1 text-dark">Възникнаха проблеми</h4>
                            <span>Уверете се, че сте попълнили данни на всички езици</span>
                        </div>
                    </div>
                @endif

                <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-5 fs-6">
                    @foreach(LaravelLocalization::getLocalesOrder() as $localeCode => $properties)
                        <li class="nav-item">
                            <a class="nav-link{{ $loop->first ? ' active' : '' }}" data-bs-toggle="tab" href="#language-tab-{{ $localeCode }}">{{ Str::ucfirst($properties['native']) }}</a>
                        </li>
                    @endforeach
                </ul>

                <div class="tab-content mb-10">
                    @foreach(LaravelLocalization::getLocalesOrder() as $localeCode => $properties)
                        <div class="tab-pane fade{{ $loop->first ? ' active show' : '' }}" id="language-tab-{{ $localeCode }}">
                            <div class="form-group mb-2">
                                <label for="title-{{ $localeCode }}" class="col-form-label">Заглавие</label>
                                <input type="text" name="languages[{{ $localeCode }}][title]" value="{{ old('languages.'.$localeCode.'.title') ?? $blogPost->getTranslation('title', $localeCode) }}" id="title-{{ $localeCode }}" class="form-control">
                                @error('languages.'.$localeCode.'.title') <span class="form-text text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group mb-2">
                                <label for="meta-description-{{ $localeCode }}" class="col-form-label">Мета описание</label>
                                @component('components.admin.forms.info-tooltip')
                                    Кратко описание на основната страница на сайта. Използва се от търсачките и има за цел даде на потребителя представа за съдържанието на страницата. Препоръчителна дължина: между 50 и 160 символа
                                @endcomponent
                                <textarea class="form-control count-symbols" maxlength="160" name="languages[{{ $localeCode }}][meta_description]" id="meta-description-{{ $localeCode }}" rows="4">{{ old('languages.'.$localeCode.'.meta_description') ?? $blogPost->getTranslation('meta_description', $localeCode) }}</textarea>
                                @error('languages.'.$localeCode.'.meta_description') <span class="form-text text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group mb-2">
                                <label for="short-description-{{ $localeCode }}" class="col-form-label">Кратко описание</label>
                                <textarea class="form-control" name="languages[{{ $localeCode }}][short_description]" id="short-description-{{ $localeCode }}" rows="4">{{ old('languages.'.$localeCode.'.short_description') ?? $blogPost->getTranslation('short_description', $localeCode) }}</textarea>
                                @error('languages.'.$localeCode.'.short_description') <span class="form-text text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group mb-2">
                                <label for="text-{{ $localeCode }}" class="col-form-label">Съдържание</label>
                                <textarea name="languages[{{ $localeCode }}][content]" id="text-{{ $localeCode }}" class="form-control wysiwyg">{{ old('languages.'.$localeCode.'.content') ?? $blogPost->getTranslation('content', $localeCode) }}</textarea>
                                @error('languages.'.$localeCode.'.content') <span class="form-text text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="form-group mb-2">
                    <label for="slug" class="form-label">
                        Слъг
                        @component('components.admin.forms.info-tooltip')
                            Ако бъде оставено празно, се попълва автоматично, като използва полето 'Заглавие'. Трябва да бъде уникално.
                        @endcomponent
                    </label>
                    <input type="text" id="slug" class="form-control" name="slug" value="{{ old('slug') ?? $blogPost->slug }}" />
                    @error('slug') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="date-published" class="col-form-label">Дата<br></label>
                    <input type="text" name="date_published" id="date-published" class="form-control" readonly value="{{ old('date_published') ?? $blogPost->date_published->toDateString() }}">
                    @error('date_published') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="image" class="col-form-label">Снимка<br></label>
                    <input type="file" name="image" id="image" class="form-control mb-2">
                    @error('image') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    @if($blogPost->image)
                        <div class="col-md-4">
                            <img src="{{ $blogPost->getImagePath() }}" alt="{{ $blogPost->title }}" class="img-fluid">
                        </div>
                    @endif
                </div>
                <div class="form-group mb-2">
                    <label for="image" class="col-form-label">OG Снимка<br></label>
                    <input type="file" name="og_image" id="og-image" class="form-control mb-2">
                    @error('og_image') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    @if($blogPost->og_image)
                        <div class="col-md-4">
                            <img src="{{ $blogPost->getOgImagePath() }}" alt="{{ $blogPost->title }}" class="img-fluid">
                        </div>
                    @endif
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Запази</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.tiny.cloud/1/p7cr7vjfknfwa5pxd4nwtw71zmye2skp8r7mao241bfkfzxa/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        $(document).ready(function () {
            $('#date-published').flatpickr()

            tinymce.init({
                // Warning: the selector must match with the id attribute
                selector: 'textarea.wysiwyg',
                height: 300,
                plugins: [
                    'advlist autolink lists link charmap print preview anchor',
                    'searchreplace visualblocks code fullscreen',
                    'insertdatetime media table contextmenu paste code',
                    'textcolor', 'code', 'image'
                ],
                toolbar: 'code | undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | forecolor backcolor | fontsizeselect fontselect | image',
                content_css: '//www.tinymce.com/css/codepen.min.css',
                images_upload_url: '{{ route('admin.wysiwyg-media.store') }}'
            });
        });
    </script>
@endpush

@push('scripts')
    <script>
        $('.count-symbols').maxlength({
            warningClass: "badge badge-warning",
            limitReachedClass: "badge badge-success"
        });
    </script>
@endpush
