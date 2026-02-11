    // Toggle sidebar untuk mobile
    const menuToggle = document.createElement('button');
    menuToggle.className = 'menu-toggle';
    menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
    document.body.appendChild(menuToggle);
    
    menuToggle.addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('active');
    });
    
    // Fungsi untuk galeri
    function viewGaleri(id) {
        window.location.href = 'view_galeri.php?id=' + id;
    }
    
    function editGaleri(id) {
        window.location.href = 'edit_galeri.php?id=' + id;
    }
    
    function deleteGaleri(id) {
        if(confirm('Apakah Anda yakin ingin menghapus galeri ini?')) {
            window.location.href = 'delete_galeri.php?id=' + id;
        }
    }
    
    // Update waktu real-time
    function updateTime() {
        const now = new Date();
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        };
        const timeString = now.toLocaleDateString('id-ID', options);
        
        const timeElement = document.querySelector('.text-muted.mb-0');
        if(timeElement) {
            const username = "<?= htmlspecialchars($username) ?>";
            timeElement.textContent = `Selamat datang, ${username}! 👋 | ${timeString}`;
        }
    }
    
    // Update setiap menit
    updateTime();
    setInterval(updateTime, 60000);
    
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