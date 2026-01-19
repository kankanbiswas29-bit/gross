<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    const imageInput = document.getElementById('image');
    // const previewImage = document.getElementById('previewImage');
    function previewSelectedImage() {
        const file = imageInput.files[0];
        if (file) {
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = function(e) {
                let html = `<img src="${e.target.result}">`;
                $('.imagesBox').html(html);
            }
        }
    }
    imageInput.addEventListener('change', previewSelectedImage);
</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>