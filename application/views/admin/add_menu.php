<!DOCTYPE html>
<html>
<head>
    <title>Tambah Menu</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Tambah Menu Baru</h2>
    <form action="<?=base_url('admin/menu/save')?>" method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label>Nama Menu</label>
            <input type="text" name="name_menu" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        
        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="price" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label>Kategori</label>
            <select name="category" class="form-control">
                <option value="drink">Drink</option>
                <option value="food">Food</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Upload Gambar</label>
            <input type="file" name="picture" class="form-control" accept="image/*" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Simpan Menu</button>
    </form>
</div>
</body>
</html>