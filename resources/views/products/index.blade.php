<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة المنتجات</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f0f2f5;
            direction: rtl;
            text-align: right;
        }
        .card-header {
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <h1 class="text-center mb-4 text-primary fw-bold">إدارة المنتجات</h1>

    <!-- رسالة نجاح -->
    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <!-- إضافة منتج -->
    <div class="card shadow mb-4">
        <div class="card-header bg-success text-white">إضافة منتج جديد</div>
        <div class="card-body">
            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label">اسم المنتج</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="col">
                        <label class="form-label">السعر</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>

                    <div class="col">
                        <label class="form-label">الكمية</label>
                        <input type="number" name="quantity" class="form-control" required>
                    </div>
                </div>

                <button class="btn btn-success">إضافة المنتج</button>
            </form>
        </div>
    </div>

    <!-- جدول المنتجات -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white">قائمة المنتجات</div>
        <div class="card-body p-0">

            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>السعر</th>
                        <th>الكمية</th>
                        <th>عمليات</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->quantity }}</td>

                        <td>
                            <!-- زر تعديل -->
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $product->id }}">
                                تعديل
                            </button>

                            <!-- زر حذف -->
                            <form action="{{ route('products.destroy', $product) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('هل تريد حذف المنتج؟')">
                                    حذف
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- مودال تعديل المنتج -->
                    <div class="modal fade" id="editModal{{ $product->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <div class="modal-header bg-warning">
                                    <h5 class="modal-title">تعديل المنتج</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <form action="{{ route('products.update', $product) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-3">
                                            <label class="form-label">اسم المنتج</label>
                                            <input type="text" name="name" class="form-control"
                                                   value="{{ $product->name }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">السعر</label>
                                            <input type="number" step="0.01" name="price"
                                                   class="form-control" value="{{ $product->price }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">الكمية</label>
                                            <input type="number" name="quantity"
                                                   class="form-control" value="{{ $product->quantity }}" required>
                                        </div>

                                        <button class="btn btn-warning">تعديل المنتج</button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>

                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
