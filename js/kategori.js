// Toggle sidebar untuk mobile
    const menuToggle = document.createElement('button');
    menuToggle.className = 'menu-toggle';
    menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
    document.body.appendChild(menuToggle);
    
    menuToggle.addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('active');
    });
    
    // Character counter untuk nama
    const namaInput = document.querySelector('input[name="nama"]');
    const namaCounter = document.getElementById('namaCounter');
    
    if(namaInput && namaCounter) {
        namaInput.addEventListener('input', function() {
            namaCounter.textContent = this.value.length;
        });
        namaCounter.textContent = namaInput.value.length;
    }
    
    // Character counter untuk deskripsi
    const deskripsiInput = document.querySelector('textarea[name="deskripsi"]');
    const deskripsiCounter = document.getElementById('deskripsiCounter');
    
    if(deskripsiInput && deskripsiCounter) {
        deskripsiInput.addEventListener('input', function() {
            deskripsiCounter.textContent = this.value.length;
        });
        deskripsiCounter.textContent = deskripsiInput.value.length;
    }
    
    // File upload preview
    const fileInput = document.getElementById('fileInput');
    const imagePreview = document.getElementById('imagePreview');
    
    if(fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            
            if(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                imagePreview.style.display = 'none';
            }
        });
    }
    
    // Confirm delete
    function confirmDelete(id, name) {
        return confirm(`Apakah Anda yakin ingin menghapus kategori "${name}"?\n\nSemua foto dalam kategori ini akan tetap ada tetapi tidak terhubung dengan kategori.`);
    }
    
    // Form validation
    const form = document.getElementById('categoryForm');
    form.addEventListener('submit', function(e) {
        const nama = document.querySelector('input[name="nama"]').value.trim();
        
        if(!nama) {
            e.preventDefault();
            alert('Nama kategori wajib diisi');
            return false;
        }
        
        return true;
    });
    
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
           sidebar.classList.contains('active') && 
           !sidebar.contains(event.target) && 
           !menuToggle.contains(event.target)) {
            sidebar.classList.remove('active');
        }
    });