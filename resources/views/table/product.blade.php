<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Document</title>
</head>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap');
        *{
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: "Kantumruy Pro", sans-serif;
            font-size: 20px
        }
    </style>
<body>
    <div class="container pt-5 px-5">
        <div class="d-flex justify-content-between bold mb-4">
            <h3>List Product</h3>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            +បញ្ជូល​បន្ថែម
            </button>
        </div>
        <table class="table table-danger pt-4 border-dark align-middle">
            <thead>
                <tr>
                    <th>P-#</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Stock</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($product as $item)
                     <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->category }}</td>
                        <td>{{ $item->price }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>{{ $item->stock }}</td>
                        <td>
                            <img src="{{ asset('uploads/'.$item->image) }}" style="border-radius: 50%" width="80" height="80" alt="">
                        </td>
                        <td>
                            <form action="{{ route('destroy.delete',$item->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-warning" onclick="return confirm('ARE YOU SURE ?')" type="submit">DELETE</button>
                            </form>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModalEdit" 
                                data-id="{{ $item->id }}" 
                                data-name="{{ $item->name }}" 
                                data-category="{{ $item->category }}" 
                                data-price="{{ $item->price }}" 
                                data-qty="{{ $item->qty }}" 
                                data-stock="{{ $item->stock }}">
                                កែតម្រូវ
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">បន្ថែមផលិតផល</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('store.post') }}" enctype="multipart/form-data" method="post">
                        @csrf
                        <div class="form-group my-3">
                            <input class="form-control" type="text" name="name" placeholder="បញ្ជូលឈ្មោះ">
                        </div>
                        <div class="form-group my-3">
                            <select class="form-control" name="category">
                                <option value="" disabled selected>Selected Cetegory</option>
                                <option value="electronics">electronics</option>
                                <option value="clothing">clothing</option>
                                <option value="books">books</option>
                                <option value="home">home</option>
                            </select>
                        </div>
                        <div class="form-group my-3">
                            <input class="form-control" type="number" name="price" placeholder="បញ្ជូលតម្លៃ">
                        </div>
                        <div class="form-group my-3">
                            <input class="form-control" type="number" name="qty" placeholder="បញ្ជូលចំនួន">
                        </div>
                        <div class="form-group my-3">
                            <input class="form-control" type="number" name="stock" placeholder="បញ្ជូល stock">
                        </div>
                        <div class="form-group my-3">
                            <label for="">បញ្ជូលរូបភាព</label>
                            <input class="form-control" type="file" name="image" placeholder="">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បិទ</button>
                            <button type="submit" class="btn btn-primary">រក្សាទុក</button>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </div>
        <!-- Modal EDIT -->
        <div class="modal fade" id="exampleModalEdit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">កែប្រែផលិតផល</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm" enctype="multipart/form-data" method="post">
                        @csrf
                        @method('PUT')
                        <div class="form-group my-3">
                            <input class="form-control" type="text" id="editName" name="name" placeholder="បញ្ជូលឈ្មោះ">
                        </div>
                        <div class="form-group my-3">
                            <select class="form-control" id="editCategory" name="category">
                                <option value="" disabled selected>Selected Category</option>
                                <option value="electronics">electronics</option>
                                <option value="clothing">clothing</option>
                                <option value="books">books</option>
                                <option value="home">home</option>
                            </select>
                        </div>
                        <div class="form-group my-3">
                            <input class="form-control" type="number" id="editPrice" name="price" placeholder="បញ្ជូលតម្លៃ">
                        </div>
                        <div class="form-group my-3">
                            <input class="form-control" type="number" id="editQty" name="qty" placeholder="បញ្ជូលចំនួន">
                        </div>
                        <div class="form-group my-3">
                            <input class="form-control" type="number" id="editStock" name="stock" placeholder="បញ្ជូល stock">
                        </div>
                        <div class="form-group my-3">
                            <label for="">បញ្ជូលរូបភាព</label>
                            <input class="form-control" type="file" name="image" placeholder="">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បិទ</button>
                            <button type="submit" class="btn btn-primary">កែប្រែ</button>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Handle edit modal population
        const editModal = document.getElementById('exampleModalEdit');
        editModal.addEventListener('show.bs.modal', function (e) {
            const button = e.relatedTarget;
            const productId = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            const category = button.getAttribute('data-category');
            const price = button.getAttribute('data-price');
            const qty = button.getAttribute('data-qty');
            const stock = button.getAttribute('data-stock');

            // Populate form fields
            document.getElementById('editName').value = name;
            document.getElementById('editCategory').value = category;
            document.getElementById('editPrice').value = price;
            document.getElementById('editQty').value = qty;
            document.getElementById('editStock').value = stock;

            // Update form action
            const editForm = document.getElementById('editForm');
            editForm.action = `{{ url('product/update') }}/${productId}`;
        });
    </script>