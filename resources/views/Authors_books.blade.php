<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📖 الكتب المستعارة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="mb-4 text-center">📖 قائمة الكتب المستعارة</h1>

    @if($borrows->count() > 0)
        <div class="row">
            @foreach($borrows as $borrow)
                @foreach($borrow->borrowBooks as $borrowBook)
                    <div class="col-md-4 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                @if($borrowBook->book)
                                    <h5 class="card-title">{{ $borrowBook->book->title }}</h5>
                                    <p class="card-text">
                                        <strong>ISBN:</strong> {{ $borrowBook->book->isbn }} <br>
                                        <strong>عدد النسخ:</strong> {{ $borrowBook->book->copies }}
                                    </p>
                                @else
                                    <h5 class="card-title text-danger">📕 كتاب غير موجود</h5>
                                    <p class="card-text text-muted">هذا السجل يشير إلى كتاب تم حذفه من قاعدة البيانات.</p>
                                @endif
                                <p class="text-muted small">
                                    <strong>تاريخ الاستعارة:</strong> {{ $borrow->borrowed_at }} <br>
                                    <strong>تاريخ الإرجاع:</strong> {{ $borrow->due_date }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    @else
        <div class="alert alert-warning text-center">
            لا توجد استعارات حالياً.
        </div>
    @endif
</div>

</body>
</html>
