<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📚 مكتبة الطلاب</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        h2 { border-bottom: 3px solid #007bff; padding-bottom: 10px; margin-bottom: 25px; }
        .divider { border-top: 3px dashed #ccc; margin: 50px 0; }
        .card { transition: transform 0.2s; }
        .card:hover { transform: scale(1.03); }
    </style>
</head>
<body>

<div class="container mt-5">

    {{-- Authors --}}
    <h2>📖 المؤلفون</h2>
    @if($authors->count() > 0)
        <div class="row">
            @foreach($authors as $author)
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $author->name }}</h5>
                            <p class="card-text text-muted">{{ $author->bio ?? 'لا يوجد نبذة' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">لا يوجد مؤلفون.</div>
    @endif

    <div class="divider"></div>

    {{-- Books --}}
    <h2>📚 الكتب المتاحة</h2>
    @if($books->count() > 0)
        <div class="row">
            @foreach($books as $book)
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $book->title }}</h5>
                            <p class="card-text">
                                <strong>ISBN:</strong> {{ $book->isbn }} <br>
                                <strong>عدد النسخ:</strong> {{ $book->copies }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">لا توجد كتب متاحة.</div>
    @endif

    <div class="divider"></div>

    {{-- Borrowed Books --}}
    <h2>📦 الكتب المستعارة</h2>
    @if($borrows->count() > 0)
        <div class="row">
            @foreach($borrows as $borrow)
    @foreach($borrow->borrowBooks as $borrowBook)
        @if($borrowBook->book) 
            <p>{{ $borrowBook->book->title }}</p>
        @else
            <p class="text-danger">📕 كتاب غير موجود في قاعدة البيانات</p>
        @endif
    @endforeach
@endforeach
        </div>
    @else
        <div class="alert alert-warning">لا توجد كتب مستعارة.</div>
    @endif

    <div class="divider"></div>

    {{-- Genres --}}
    <h2>🎭 التصنيفات</h2>
    @if($genres->count() > 0)
        <div class="row">
            @foreach($genres as $genre)
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $genre->name }}</h5>
                            <p class="card-text text-muted">{{ $genre->description ?? 'لا يوجد وصف' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">لا توجد تصنيفات.</div>
    @endif

    <div class="divider"></div>

    {{-- Racks --}}
    <h2>🗄️ الأرفف</h2>
    @if($racks->count() > 0)
        <div class="row">
            @foreach($racks as $rack)
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">رف: {{ $rack->name }}</h5>
                            <p class="card-text">
                                <strong>المكان:</strong> {{ $rack->location ?? 'غير محدد' }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">لا توجد أرفف.</div>
    @endif

</div>

</body>
</html>
