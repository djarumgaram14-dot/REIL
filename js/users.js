    // Toggle sidebar untuk mobile
    const menuToggle = document.createElement('button');
    menuToggle.className = 'menu-toggle';
    menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
    document.body.appendChild(menuToggle);
    
    menuToggle.addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('active');
    });
    
    // Edit User Modal
    const editModal = document.getElementById('editUserModal');
    if(editModal) {
        editModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-id');
            const username = button.getAttribute('data-username');
            const email = button.getAttribute('data-email');
            const role = button.getAttribute('data-role');
            
            document.getElementById('editUserId').value = userId;
            document.getElementById('editUsername').value = username;
            document.getElementById('editRole').value = role;
            
            const emailInput = document.getElementById('editEmail');
            if(emailInput) {
                emailInput.value = email;
            }
        });
    }
    
    // Confirm delete
    function confirmDelete(username) {
        return confirm(`Apakah Anda yakin ingin menghapus user "${username}"?\n\nSemua data yang terkait dengan user ini akan dihapus.`);
    }
    
    // Form validation for add user
    const addUserForm = document.getElementById('addUserForm');
    if(addUserForm) {
        addUserForm.addEventListener('submit', function(e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirmPassword = document.querySelector('input[name="confirm_password"]').value;
            
            if(password !== confirmPassword) {
                e.preventDefault();
                alert('Konfirmasi password tidak cocok!');
                return false;
            }
            
            if(password.length < 6) {
                e.preventDefault();
                alert('Password minimal 6 karakter!');
                return false;
            }
            
            return true;
        });
    }
    
    // Form validation for edit user
    const editUserForm = document.getElementById('editUserForm');
    if(editUserForm) {
        editUserForm.addEventListener('submit', function(e) {
            const password = document.querySelector('#editUserForm input[name="password"]').value;
            const confirmPassword = document.querySelector('#editUserForm input[name="confirm_password"]').value;
            
            // Only validate if password is being changed
            if(password && password !== confirmPassword) {
                e.preventDefault();
                alert('Konfirmasi password tidak cocok!');
                return false;
            }
            
            if(password && password.length < 6) {
                e.preventDefault();
                alert('Password minimal 6 karakter!');
                return false;
            }
            
            return true;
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