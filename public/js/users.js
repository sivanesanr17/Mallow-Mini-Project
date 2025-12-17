
let timeout;

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    const paginationLinks = document.getElementById('paginationLinks');
    const userTableBody = document.getElementById('user-table-body');
    
    if (!searchInput) return; // Exit if no search input found

    searchInput.addEventListener('keyup', function() {
        clearTimeout(timeout);
        const keyword = this.value.trim();

        // Restore pagination when search is empty
        if (keyword === '') {
            if (paginationLinks) {
                paginationLinks.style.display = 'block';
            }
            
            // Restore original table content (from initial page load)
            const originalRows = document.querySelectorAll('[data-original]');
            if (originalRows.length) {
                userTableBody.innerHTML = '';
                originalRows.forEach(row => {
                    userTableBody.appendChild(row.cloneNode(true));
                });
            }
            return;
        }

        timeout = setTimeout(() => {
            axios.get("/users", {
                params: { 
                    search: keyword,
                    _t: new Date().getTime() // Cache buster
                },
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "Accept": "application/json"
                }
            })
            .then(res => {
                console.log('API Response:', res.data); // Debug log
                
                // Check if response has the expected structure
                const users = res.data && res.data.users ? res.data.users : [];
                userTableBody.innerHTML = '';

                if (!users.length) {
                    userTableBody.innerHTML = `
                        <tr>
                            <td colspan="6" class="text-center">No users found.</td>
                        </tr>`;
                    
                    // Hide pagination when showing search results
                    if (paginationLinks) {
                        paginationLinks.style.display = 'none';
                    }
                    return;
                }

                users.forEach(user => {
                    const roles = (user.roles && user.roles.length)
                        ? user.roles.map(r => `<span class="badge">${r.name}</span>`).join('')
                        : `<span class="text-muted">No role</span>`;

                    userTableBody.innerHTML += `
                        <tr>
                            <td>${user.id}</td>
                            <td>${user.first_name} ${user.last_name || ''}</td>
                            <td>${user.email}</td>
                            <td>${roles}</td>
                            <td>${user.created_at}</td>
                            <td class="action-cell">
                                <a href="/users/${user.id}" class="btn-show">Show</a>
                                <a href="/users/${user.id}/edit" class="btn-edit">Edit</a>
                                <button class="btn-delete"
                                    onclick="openDeleteModal('/users/${user.id}', '${user.first_name}')">
                                    Delete
                                </button>
                            </td>
                        </tr>`;
                });

                // Hide pagination when showing search results
                if (paginationLinks) {
                    paginationLinks.style.display = 'none';
                }
            })
            .catch(err => {
                console.error('Search error:', err);
                userTableBody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center text-danger">Error loading search results.</td>
                    </tr>`;
            });
        }, 300);
    });
});

// ================= DELETE MODAL =================
function openDeleteModal(url, name) {
    const modal = document.getElementById('deleteModal');
    const message = document.getElementById('deleteMessage');
    const form = document.getElementById('deleteForm');

    message.textContent = `Are you sure you want to delete "${name}"?`;
    form.action = url;
    modal.style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('deleteModal');
    if (event.target === modal) {
        modal.style.display = 'none';
    }
});