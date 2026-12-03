@if(Auth::user()->type !== 'vendor')
<div class="notification-area" onclick="toggleNotifications(event)">
  <div class="notification-bell">
     <svg class="icon" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
     <div class="notification-badge" id="notificationBadge" style="display:none;">0</div>
  </div>
  <div class="notification-dropdown" id="notificationDropdown" onclick="event.stopPropagation()">
     <div class="notification-header">
        <span>Notifications 🔔</span>
     </div>
     <div class="notification-list" id="notificationList">
        <div style="text-align:center; padding:20px; color:#95a5a6;">No new notifications</div>
     </div>
  </div>
</div>

<style>
    .notification-item-text { color: #2d3748; }
    body.dark-mode .notification-item-text { color: #f7fafc; }
    body.dark-mode .notification-list div[style*="border-bottom"] { border-color: #334155 !important; }
    .notification-area {
        margin-right: 0 !important;
    }
</style>

<script>
    function toggleNotifications(event) {
        event.stopPropagation();
        const dropdown = document.getElementById('notificationDropdown');
        document.querySelectorAll('.category-dropdown-list').forEach(el => el.style.display = 'none');
        
        dropdown.classList.toggle('active');
        if (dropdown.classList.contains('active')) {
            fetchNotifications();
        }
    }

    async function fetchNotifications() {
        try {
            const res = await fetch("{{ route('notifications.index') }}");
            const notifications = await res.json();
            const list = document.getElementById('notificationList');
            const badge = document.getElementById('notificationBadge');
            
            if (notifications.length > 0) {
                badge.style.display = 'flex';
                badge.textContent = notifications.length;
                list.innerHTML = '';
                notifications.forEach(n => {
                    const msg = n.data.message || n.data;
                    const div = document.createElement('div');
                    div.style.padding = '15px';
                    div.style.borderBottom = '1px solid #f1f5f9';
                    div.style.fontSize = '14px';
                    div.innerHTML = `
                        <div class="notification-item-text">${msg}</div>
                    `;
                    list.appendChild(div);
                });
            } else {
                badge.style.display = 'none';
                list.innerHTML = '<div style="text-align:center; padding:20px; color:#95a5a6;">No new notifications</div>';
            }
        } catch (e) {
            console.error(e);
        }
    }

    document.addEventListener('click', () => {
        const dropdown = document.getElementById('notificationDropdown');
        if (dropdown) dropdown.classList.remove('active');
        document.querySelectorAll('.category-dropdown-list').forEach(el => el.style.display = 'none');
    });

    document.addEventListener('DOMContentLoaded', () => {
        fetchNotifications();
    });
</script>
@endif
