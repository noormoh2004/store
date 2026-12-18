@extends('layout.admin')
@section('content')
    <div class="py-3">
        <form action="{{ url('products/store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">اسم المنتج</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="اسم المنتج">
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">الكمية</label>
                <input type="number" class="form-control" id="quantity" name="quantity" value="{{ old('quantity') }}" placeholder="الكمية">
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">السعر</label>
                <input type="number" class="form-control" id="price" name="price" value="{{ old('price') }}" placeholder="السعر">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">الوصف</label>
                <textarea class="form-control" id="description" name="description" rows="3" placeholder="الوصف">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="category" class="form-label">اختر الصنف</label>
                <select class="form-control" name="category_id" id="category">
                    <option value="#">اختر الصنف</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach


                </select>
            </div>

            <div class="mb-3">
                <input type="submit" value="احفظ" class="btn btn-info">
            </div>
        </form>
    </div>
@endsection
