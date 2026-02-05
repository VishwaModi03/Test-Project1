<div>
    <h2>Add Product</h2>

    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST"
          action="{{ route('products.store') }}"
          enctype="multipart/form-data"
          onsubmit="">
        @csrf

        <label>Product Name</label><br>
        <input type="text" name="name" required><br><br>

        <label>Price</label><br>
        <input type="number" name="price" step="0.01" required><br><br>

        <label>Quantity</label><br>
        <input type="number" name="quantity" required><br><br>

        <label>Product Image</label><br>
        <input type="file" id="image" accept="image/*"><br><br>

        <img id="preview" style="max-width:300px; display:none;"><br>

        <button type="button" onclick="rotateImage()">Rotate</button>
        <button type="button" onclick="cropImage()">Crop</button><br><br>

        <input type="hidden" name="cropped_image" id="cropped_image">

        <button type="submit">Save Product</button>
    </form>
</div>

<link href="https://unpkg.com/cropperjs/dist/cropper.css" rel="stylesheet">
<script src="https://unpkg.com/cropperjs/dist/cropper.js"></script>

<script>
let cropper;
const imageInput = document.getElementById('image');
const previewImage = document.getElementById('preview');

imageInput.addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;

    if (file.size > 1024 * 1024) {
        alert('Image must be less than 1MB');
        imageInput.value = '';
        return;
    }

    if (!['image/jpeg','image/png','image/jpg'].includes(file.type)) {
        alert('Only JPG/PNG allowed');
        imageInput.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = function (event) {
        previewImage.src = event.target.result;
        previewImage.style.display = 'block';

        if (cropper) cropper.destroy();

        cropper = new Cropper(previewImage, {
            aspectRatio: 1,
            viewMode: 1
        });
    };
    reader.readAsDataURL(file);
});

function rotateImage() {
    if (!cropper) {
        alert('Select image first');
        return;
    }
    cropper.rotate(90);
}

function cropImage() {
    if (!cropper) {
        alert('Select image first');
        return;
    }

    const canvas = cropper.getCroppedCanvas({
        width: 300,
        height: 300
    });

    document.getElementById('cropped_image').value =
        canvas.toDataURL('image/png');

    alert('Image cropped successfully!');
}

function validateCrop() {
    if (imageInput.files.length > 0 &&
        !document.getElementById('cropped_image').value) {
        alert('Please crop image before submit');
        return false;
    }
    return true;
}
</script>
