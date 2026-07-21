@extends('admin.master')

@section('title', 'Products')

@section('content')

<main class="app-wrapper">

  <div class="container">

    <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
      <div class="clearfix">
        <h1 class="app-page-title">
          <span class="text-primary"></span> products
        </h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a href="index.html">Dashboard</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">products</li>
          </ol>
        </nav>
      </div>
      <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
        <i class="fi fi-rr-plus me-1"></i> Add Products
      </button>
    </div>



    <div class="row">

      <div class="col-lg-12">
        <div class="card overflow-hidden">
          <div class="card-header d-flex gap-3 flex-wrap align-items-center justify-content-between border-0 pb-0">
            <h6 class="card-title mb-0">All Products</h6>
            <!-- <div class="d-flex gap-3 flex-wrap">
                            <div id="dt_PageEmployeeLeave_Search"></div>
                            <button type="button" class="btn btn-sm btn-outline-light btn-shadow waves-effect">Download Contacts</button>
                            <select class="selectpicker" data-style="btn-sm btn-outline-light btn-shadow waves-effect">
                                <option value="pending">2024</option>
                                <option>2023</option>
                                <option>2022</option>
                                <option>2021</option>
                            </select>
                        </div> -->
          </div>
          <div class="card-body p-2">
            <table id="dt_PageEmployeeLeave" class="table display table-row-rounded">
              <thead class="table-light">
                <tr>
                  <th class="minw-180px">Name</th>
                  <th class="minw-160px">Category</th>
                  <th class="minw-120px">Price</th>
                  <th class="minw-120px">Old Price</th>
                  <th class="minw-120px">Rating</th>
                  <th class="minw-110px">Badge</th>
                  <th class="minw-120px">Stock</th>
                  <th class="minw-160px">Image</th>
                  <th class="minw-160px">Hover Image</th>
                  <th class="minw-220px">Description</th>
                  <th class="minw-100px text-end">Action</th>
                </tr>
              </thead>
              <tbody>

                @if ($products->count() > 0)
                @foreach($products as $product)
                <tr>
                  <td>
                    <div class="d-flex align-items-center mw-175px">
                      <!-- <div class="avatar avatar-xxs rounded-circle">
                                                        <img src="{{ asset($product->image_url ?? 'admin/assets/images/avatar/avatar4.webp') }}" alt="{{ $product->name }}">
                                                    </div> -->
                      <div class="ms-2 me-auto">{{ $product->name }}</div>
                    </div>
                  </td>
                  <td>{{ $product->category ?? '-' }}</td>
                  <td>${{ number_format($product->price, 2) }}</td>
                  <td>${{ number_format($product->old_price ?? 0, 2) }}</td>
                  <td>{{ $product->rating ?? 0 }}%</td>
                  <td>{{ $product->badge ?? '-' }}</td>
                  <td>{{ $product->stock }}</td>
                  <td>
                    <img src="{{ asset($product->image_url ?? 'admin/assets/images/avatar/avatar4.webp') }}" alt="{{ $product->name }}" class="img-fluid rounded" style="max-width: 80px;">
                  </td>
                  <td>
                    <img src="{{ asset($product->hover_image_url ?? $product->image_url ?? 'admin/assets/images/avatar/avatar4.webp') }}" alt="{{ $product->name }} hover" class="img-fluid rounded" style="max-width: 80px;">
                  </td>
                  <td>{{ $product->description }}</td>
                  <td>
                    <div class="d-flex gap-2 justify-content-end">
                      <!-- <button class="btn btn-white btn-sm btn-shadow btn-icon waves-effect" type="button">
                                                        <i class="fi fi-rr-eye"></i>
                                                    </button> -->
                      <div class="btn-group">
                        <button class="btn btn-white btn-sm btn-shadow btn-icon waves-effect dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="fi fi-rr-menu-dots"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                          <li>
                            <button type="button" class="dropdown-item edit-product" data-bs-toggle="modal" data-bs-target="#editProductModal" data-update-url="{{ route('admin.products.update', $product) }}" data-name="{{ $product->name }}" data-category="{{ $product->category }}" data-price="{{ $product->price }}" data-old-price="{{ $product->old_price }}" data-rating="{{ $product->rating }}" data-badge="{{ $product->badge }}" data-stock="{{ $product->stock }}" data-description="{{ $product->description }}">Edit</button>
                          </li>
                          <li>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="dropdown-item text-danger">Delete</button>
                            </form>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
                @endforeach
                @else
                <tr>
                  <td colspan="10" class="text-center">No products found.</td>
                </tr>
                @endif
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>



    <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header py-3">
            <h5 class="modal-title">Add Product</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            @if ($errors->storeProduct->any())
              <div class="alert alert-danger" role="alert"><strong>Please correct the errors below.</strong></div>
            @endif
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="mb-3">
                <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name', 'storeProduct') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Enter product name" required>
                @error('name', 'storeProduct')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="category" class="form-label">Category</label>
                  <input type="text" class="form-control @error('category', 'storeProduct') is-invalid @enderror" id="category" name="category" value="{{ old('category') }}" placeholder="Enter category">
                  @error('category', 'storeProduct')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                  <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
                  <input type="number" step="0.01" min="0" class="form-control @error('price', 'storeProduct') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}" placeholder="0.00" required>
                  @error('price', 'storeProduct')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="old_price" class="form-label">Old Price</label>
                  <input type="number" step="0.01" min="0" class="form-control @error('old_price', 'storeProduct') is-invalid @enderror" id="old_price" name="old_price" value="{{ old('old_price') }}" placeholder="0.00">
                  @error('old_price', 'storeProduct')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                  <label for="rating" class="form-label">Rating (%)</label>
                  <input type="number" min="0" max="100" class="form-control @error('rating', 'storeProduct') is-invalid @enderror" id="rating" name="rating" value="{{ old('rating') }}" placeholder="70">
                  @error('rating', 'storeProduct')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="badge" class="form-label">Badge</label>
                  <input type="text" class="form-control @error('badge', 'storeProduct') is-invalid @enderror" id="badge" name="badge" value="{{ old('badge') }}" placeholder="Hot / New / Sale">
                  @error('badge', 'storeProduct')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                  <label for="stock" class="form-label">Stock <span class="text-danger">*</span></label>
                  <input type="number" min="0" class="form-control @error('stock', 'storeProduct') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock') }}" placeholder="10" required>
                  @error('stock', 'storeProduct')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>
              <div class="mb-3">
                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                <textarea class="form-control @error('description', 'storeProduct') is-invalid @enderror" id="description" name="description" rows="2" placeholder="Enter product description" required>{{ old('description') }}</textarea>
                @error('description', 'storeProduct')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="mb-3">
                <label for="image" class="form-label">Product Image <span class="text-danger">*</span></label>
                <input type="file" class="form-control @error('image', 'storeProduct') is-invalid @enderror" id="image" name="image" accept="image/jpeg,image/png,image/webp" required>
                @error('image', 'storeProduct')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="mb-3">
                <label for="hover_image" class="form-label">Hover Image</label>
                <input type="file" class="form-control @error('hover_image', 'storeProduct') is-invalid @enderror" id="hover_image" name="hover_image" accept="image/jpeg,image/png,image/webp">
                @error('hover_image', 'storeProduct')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="text-end">
                <button type="submit" class="btn btn-success">Add Product</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header py-3">
            <h5 class="modal-title">Edit Product</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="editProductForm" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PUT')
              <div class="mb-3"><label class="form-label">Product Name</label><input type="text" class="form-control" id="edit_name" name="name" required></div>
              <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Category</label><input type="text" class="form-control" id="edit_category" name="category"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Price</label><input type="number" step="0.01" min="0" class="form-control" id="edit_price" name="price" required></div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Old Price</label><input type="number" step="0.01" min="0" class="form-control" id="edit_old_price" name="old_price"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Rating (%)</label><input type="number" min="0" max="100" class="form-control" id="edit_rating" name="rating"></div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Badge</label><input type="text" class="form-control" id="edit_badge" name="badge"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Stock</label><input type="number" min="0" class="form-control" id="edit_stock" name="stock" required></div>
              </div>
              <div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" id="edit_description" name="description" rows="2" required></textarea></div>
              <div class="mb-3"><label class="form-label" for="edit_image">Product Image</label><input type="file" class="form-control" id="edit_image" name="image" accept="image/jpeg,image/png,image/webp"><small class="text-muted">Leave empty to keep the current image.</small></div>
              <div class="mb-3"><label class="form-label" for="edit_hover_image">Hover Image</label><input type="file" class="form-control" id="edit_hover_image" name="hover_image" accept="image/jpeg,image/png,image/webp"><small class="text-muted">Leave empty to keep the current hover image.</small></div>
              <div class="text-end"><button type="submit" class="btn btn-success">Update Product</button></div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script>
      @if ($errors->storeProduct->any())
        document.addEventListener('DOMContentLoaded', () => {
          bootstrap.Modal.getOrCreateInstance(document.getElementById('addEmployeeModal')).show();
        });
      @endif

      document.querySelectorAll('.edit-product').forEach((button) => {
        button.addEventListener('click', () => {
          document.getElementById('editProductForm').action = button.dataset.updateUrl;
          const fields = ['name', 'category', 'price', 'oldPrice', 'rating', 'badge', 'stock', 'description'];
          fields.forEach((field) => {
            const inputId = 'edit_' + field.replace(/[A-Z]/g, letter => '_' + letter.toLowerCase());
            document.getElementById(inputId).value = button.dataset[field] || '';
          });
        });
      });
    </script>
  </div>
</main>

@endsection