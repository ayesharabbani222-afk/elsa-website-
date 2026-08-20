



<header class="topbar" data-navbarbg="skin6">
    <nav class="navbar top-navbar navbar-expand-lg">
        <div class="navbar-header" data-logobg="skin6">
            <a class="nav-toggler waves-effect waves-light d-block d-lg-none" href="javascript:void(0)">
                <i class="ti-menu ti-close"></i>
            </a>

            <div class="navbar-brand">
                @php
                    $siteSettings = DB::table('site_settings')->first();
                    $logoPath = $siteSettings->logo_path ?? null;
                @endphp

                @if ($logoPath && file_exists(public_path($logoPath)))
                    @php
                        $logoUrl = asset($logoPath);
                        $altText = $siteSettings->website_name ?? config('app.name');
                    @endphp

                    <img src="{{ $logoUrl }}" alt="{{ $altText }} Logo" height="60" width="80"
                        class="me-2" style="margin-left: 30px;">
                @else
                    <div class="me-2 bg-light d-inline-block" style="height:60px; width:90px; margin-left:30px;"></div>
                @endif
            </div>

            <a class="topbartoggler d-block d-lg-none waves-effect waves-light" href="javascript:void(0)"
                data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="ti-more"></i>
            </a>
        </div>

        <div class="navbar-collapse collapse" id="navbarSupportedContent">
            <ul class="navbar-nav float-left me-auto ms-3 ps-1">
                <meta name="csrf-token" content="{{ csrf_token() }}">

                <style>
                    @keyframes shake {
                        10%, 90% { transform: rotate(-5deg); }
                        20%, 80% { transform: rotate(5deg); }
                        30%, 50%, 70% { transform: rotate(-8deg); }
                        40%, 60% { transform: rotate(8deg); }
                    }

                    .shake {
                        animation: shake 0.5s ease-in-out both;
                    }

                    .dropdown-menu.mailbox {
                        min-width: 330px;
                        width: auto;
                        padding: 0;
                    }

                    #notification-container {
                        height: 300px;
                        overflow-y: scroll;
                        -webkit-overflow-scrolling: touch;
                    }

                    #notification-container::-webkit-scrollbar {
                        width: 0;
                        height: 0;
                        background: transparent;
                    }

                    .message-item:hover {
                        background-color: rgba(0, 0, 0, 0.05);
                        transition: background-color 0.2s ease;
                    }
                </style>

                @php
                    $user = Auth::guard('web')->user();
                    $isSuperAdmin = $user && method_exists($user, 'hasRole') && $user->hasRole('Super Admin');

                    if ($isSuperAdmin) {
                        $unreadCount = DB::table('notifications')->whereNull('read_at')->count();
                    } else {
                        $unreadCount = $user ? $user->unreadNotifications()->count() : 0;
                    }
                @endphp

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle pl-md-3 position-relative" href="javascript:void(0)"
                        id="bellDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false">
                        <span><i data-feather="bell" class="svg-icon"></i></span>

                        @if ($unreadCount > 0)
                            <span id="notification-count" class="badge text-bg-primary notify-no rounded-circle">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </a>

                    <div class="dropdown-menu dropdown-menu-left mailbox animated bounceInDown">
                        <ul class="list-style-none mb-0">
                            <li>
                                <div class="message-center notifications position-relative" id="notification-container">
                                    <div class="text-center py-3">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <a class="nav-link pt-3 text-center text-dark"
                                    href="{{ route('cfadmin.notifications.index') }}">
                                    <strong>Check all notifications</strong>
                                    <i class="fa fa-angle-right"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        loadNotifications();
                        setInterval(checkNewNotifications, 30000);

                        const bellDropdown = document.getElementById('bellDropdown');
                        if (bellDropdown) {
                            bellDropdown.addEventListener('click', function() {
                                loadNotifications();
                            });
                        }

                        function loadNotifications() {
                            fetch("{{ route('cfadmin.notifications.fetch') }}", {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                const container = document.getElementById('notification-container');
                                if (!container) return;

                                if (data.notifications && data.notifications.length > 0) {
                                    container.innerHTML = data.notifications.map(notification => `
                                        <a href="${notification.data.url || 'javascript:void(0)'}"
                                           class="message-item d-flex align-items-center border-bottom px-3 py-2 mark-as-read"
                                           data-id="${notification.id}">
                                            <div class="btn btn-${notification.data.type == 'order_cancellation' ? 'danger' : 'primary'} rounded-circle btn-circle">
                                                <i data-feather="${notification.data.type == 'order_cancellation' ? 'x-circle' : 'bell'}" class="text-white"></i>
                                            </div>
                                            <div class="w-75 d-inline-block v-middle ps-2">
                                                <h6 class="message-title mb-0 mt-1">
                                                    ${notification.data.title || notification.data.message || 'Notification'}
                                                </h6>
                                                <span class="font-12 text-nowrap d-block text-muted">
                                                    ${new Date(notification.created_at).toLocaleTimeString('en-US', {hour: 'numeric', minute: '2-digit', hour12: true})} • ${timeSince(new Date(notification.created_at))}
                                                </span>
                                            </div>
                                        </a>
                                    `).join('');

                                    if (window.feather) {
                                        feather.replace();
                                    }

                                    bindMarkAsRead();
                                } else {
                                    container.innerHTML = '<div class="px-3 py-2 text-center text-muted">No new notifications</div>';
                                }
                            })
                            .catch(error => {
                                console.error('Notification fetch error:', error);
                            });
                        }

                        function bindMarkAsRead() {
                            document.querySelectorAll('.mark-as-read').forEach(el => {
                                el.addEventListener('click', function() {
                                    const id = this.dataset.id;

                                    fetch("{{ route('cfadmin.notifications.markAsRead') }}", {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                            'Accept': 'application/json',
                                            'X-Requested-With': 'XMLHttpRequest'
                                        },
                                        body: JSON.stringify({ id })
                                    }).then(() => {
                                        loadNotifications();
                                        updateNotificationCount();
                                    }).catch(error => {
                                        console.error('Mark as read error:', error);
                                    });
                                });
                            });
                        }

                        function checkNewNotifications() {
                            fetch("{{ route('cfadmin.notifications.count') }}", {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(res => res.json())
                            .then(data => {
                                const oldCount = parseInt(document.getElementById('notification-count')?.textContent || 0, 10);
                                const newCount = parseInt(data.count || 0, 10);

                                updateNotificationBadge(newCount);

                                if (newCount > oldCount) {
                                    vibrateBell();
                                    loadNotifications();
                                }
                            })
                            .catch(error => {
                                console.error('Notification count error:', error);
                            });
                        }

                        function updateNotificationBadge(count) {
                            const bellIcon = document.querySelector('#bellDropdown span');
                            let countElement = document.getElementById('notification-count');

                            if (count > 0) {
                                if (!countElement && bellIcon) {
                                    countElement = document.createElement('span');
                                    countElement.id = 'notification-count';
                                    countElement.className = 'badge text-bg-primary notify-no rounded-circle';
                                    bellIcon.parentNode.insertBefore(countElement, bellIcon.nextSibling);
                                }

                                if (countElement) {
                                    countElement.textContent = count;
                                }
                            } else {
                                if (countElement) {
                                    countElement.remove();
                                }
                            }
                        }

                        function updateNotificationCount() {
                            fetch("{{ route('cfadmin.notifications.count') }}", {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(res => res.json())
                            .then(data => {
                                updateNotificationBadge(parseInt(data.count || 0, 10));
                            })
                            .catch(error => {
                                console.error('Update count error:', error);
                            });
                        }

                        function vibrateBell() {
                            if ('vibrate' in navigator) {
                                navigator.vibrate([100, 50, 100]);
                            }

                            const bellIcon = document.querySelector('#bellDropdown i');
                            if (bellIcon) {
                                bellIcon.classList.add('shake');
                                setTimeout(() => bellIcon.classList.remove('shake'), 500);
                            }
                        }

                        function timeSince(date) {
                            const seconds = Math.floor((new Date() - date) / 1000);

                            let interval = Math.floor(seconds / 31536000);
                            if (interval >= 1) return interval + " year" + (interval === 1 ? "" : "s") + " ago";

                            interval = Math.floor(seconds / 2592000);
                            if (interval >= 1) return interval + " month" + (interval === 1 ? "" : "s") + " ago";

                            interval = Math.floor(seconds / 86400);
                            if (interval >= 1) return interval + " day" + (interval === 1 ? "" : "s") + " ago";

                            interval = Math.floor(seconds / 3600);
                            if (interval >= 1) return interval + " hour" + (interval === 1 ? "" : "s") + " ago";

                            interval = Math.floor(seconds / 60);
                            if (interval >= 1) return interval + " minute" + (interval === 1 ? "" : "s") + " ago";

                            return Math.floor(seconds) + " second" + (seconds === 1 ? "" : "s") + " ago";
                        }
                    });
                </script>
            </ul>

            <ul class="navbar-nav float-end">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <span class="ms-2 d-none d-lg-inline-block">
                            <span>Hello,</span>
                            <span class="text-dark">{{ auth()->user()->name }}</span>
                            <i data-feather="chevron-down" class="svg-icon"></i>
                        </span>
                    </a>

                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-right user-dd animated flipInY">
                        <a href="/cfadmin/profile" class="dropdown-item">
                            <i data-feather="settings" class="svg-icon me-2 ms-1"></i>
                            Account Setting
                        </a>

                        <div class="dropdown-divider"></div>

                        <form method="POST" action="{{ route('logout') }}" class="dropdown-item">
                            @csrf
                            <a class="d-flex align-items-center text-decoration-none" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                <i data-feather="log-out" class="feather-icon me-2 ms-1"></i>
                                <span>Logout</span>
                            </a>
                        </form>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</header>
