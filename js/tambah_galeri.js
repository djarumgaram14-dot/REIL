// Toggle sidebar untuk mobile
const menuToggle = document.createElement('button');
menuToggle.className = 'menu-toggle';
menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
document.body.appendChild(menuToggle);

menuToggle.addEventListener('click', function() {
    document.querySelector('.sidebar').classList.toggle('active');
});

// Character counter untuk judul
const judulInput = document.querySelector('input[name="judul"]');
const judulCounter = document.getElementById('judulCounter');

if(judulInput && judulCounter) {
    judulInput.addEventListener('input', function() {
        const length = this.value.length;
        judulCounter.textContent = length;
        
        if(length > 180) {
            judulCounter.classList.add('warning');
        } else {
            judulCounter.classList.remove('warning');
        }
        
        if(length >= 200) {
            judulCounter.classList.add('danger');
        } else {
            judulCounter.classList.remove('danger');
        }
    });
    
    // Initialize counter
    judulCounter.textContent = judulInput.value.length;
}

// Character counter untuk deskripsi
const deskripsiInput = document.querySelector('textarea[name="deskripsi"]');
const deskripsiCounter = document.getElementById('deskripsiCounter');

if(deskripsiInput && deskripsiCounter) {
    deskripsiInput.addEventListener('input', function() {
        const length = this.value.length;
        deskripsiCounter.textContent = length;
        
        if(length > 900) {
            deskripsiCounter.classList.add('warning');
        } else {
            deskripsiCounter.classList.remove('warning');
        }
        
        if(length >= 1000) {
            deskripsiCounter.classList.add('danger');
        } else {
            deskripsiCounter.classList.remove('danger');
        }
    });
    
    // Initialize counter
    deskripsiCounter.textContent = deskripsiInput.value.length;
}

// File upload preview
const fileInput = document.getElementById('fileInput');
const fileName = document.getElementById('fileName');
const imagePreview = document.getElementById('imagePreview');

if(fileInput) {
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        
        if(file) {
            // Show file name
            if(fileName) {
                fileName.textContent = file.name;
                fileName.style.display = 'block';
            }
            
            // Show preview
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            if(fileName) fileName.style.display = 'none';
            imagePreview.style.display = 'none';
        }
    });
}

// Form validation and loading
const form = document.getElementById('uploadForm');
const loading = document.getElementById('loading');

if(form) {
    form.addEventListener('submit', function(e) {
        // Basic validation
        const judul = document.querySelector('input[name="judul"]').value.trim();
        const kategori = document.querySelector('select[name="kategori"]').value;
        const file = document.querySelector('input[name="foto"]').files[0];
        
        let isValid = true;
        
        // Clear previous errors
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        document.querySelectorAll('.invalid-feedback').forEach(el => {
            el.style.display = 'none';
        });
        
        // Validate judul
        if(!judul) {
            document.querySelector('input[name="judul"]').classList.add('is-invalid');
            isValid = false;
        }
        
        // Validate kategori
        if(!kategori) {
            document.querySelector('select[name="kategori"]').classList.add('is-invalid');
            isValid = false;
        }
        
        // Validate file
        if(!file) {
            document.querySelector('.file-upload-container').style.borderColor = '#dc3545';
            isValid = false;
        } else {
            // Check file type
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if(!allowedTypes.includes(file.type)) {
                alert('Hanya file gambar (JPG, PNG, GIF, WebP) yang diizinkan');
                isValid = false;
            }
            
            // Check file size (5MB)
            if(file.size > 5 * 1024 * 1024) {
                alert('Ukuran file maksimal 5MB');
                isValid = false;
            }
        }
        
        if(!isValid) {
            e.preventDefault();
            return false;
        }
        
        // Show loading
        if(loading) loading.style.display = 'block';
        
        return true;
    });
}

// Reset form
const resetBtn = document.querySelector('button[type="reset"]');
if(resetBtn) {
    resetBtn.addEventListener('click', function() {
        if(fileName) fileName.style.display = 'none';
        if(imagePreview) imagePreview.style.display = 'none';
        if(document.querySelector('.file-upload-container')) {
            document.querySelector('.file-upload-container').style.borderColor = '';
        }
        
        // Reset counters
        if(judulCounter) judulCounter.textContent = '0';
        if(deskripsiCounter) deskripsiCounter.textContent = '0';
    });
}

// Auto-hide sidebar di mobile
window.addEventListener('resize', function() {
    if(window.innerWidth > 992) {
        document.querySelector('.sidebar').classList.remove('active');
    }
});

// Close sidebar ketika klik di luar (untuk mobile)
document.addEventListener('click', function(event) {
    const sidebar = document.querySelector('.sidebar');
    const menuToggle = document.querySelector('.menu-toggle');
    
    if(window.innerWidth <= 992 && 
       sidebar && sidebar.classList.contains('active') && 
       !sidebar.contains(event.target) && 
       !menuToggle.contains(event.target)) {
        sidebar.classList.remove('active');
    }
});