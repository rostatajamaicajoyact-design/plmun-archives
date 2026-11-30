<!DOCTYPE html>
<html>
<head>
    <title>PLMun Archives</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #222;
            margin: 0;
        }

        /* --- Navigation Bar Styles --- */
        nav {
            background: #0d1f36;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 60px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-brand {
            color: white;
            font-size: 1.2rem;
            font-weight: bold;
            text-decoration: none;
            letter-spacing: 0.5px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 14px;
            margin: 0;
            padding: 0;
            align-items: center;
        }

        .nav-links a {
            color: #e0e6ed;
            text-decoration: none;
            font-size: 0.95rem;
            padding: 8px 12px;
            border-radius: 5px;
            transition: background 0.3s, color 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: #142d4e;
            color: white;
        }

        .nav-links .nav-btn {
            background: #2b5894;
            color: white;
            font-weight: bold;
        }

        .nav-links .nav-btn:hover {
            background: #3a72bd;
        }

        /* --- Top-Right Profile & Logout --- */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .profile-badge {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #142d4e;
            padding: 5px 12px 5px 6px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .profile-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #2b5894;
            color: #ffffff;
            font-weight: bold;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
        }

        .profile-info {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .profile-username {
            color: #ffffff;
            font-size: 0.86rem;
            font-weight: bold;
        }

        .profile-student-num {
            color: #b8c7da;
            font-size: 0.74rem;
        }

        .btn-logout {
            background: #c0392b;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 0.9rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.25s;
        }

        .btn-logout:hover {
            background: #e74c3c;
        }
        /* ---------------------------------- */

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px;
        }

        /* --- 3-Column Gallery Grid --- */
        .gallery {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 10px;
        }

        .card {
            background: white;
            padding: 16px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-direction: column;
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 6px;
        }

        .card h3 {
            margin: 14px 0 6px;
            font-size: 1.15rem;
            color: #142d4e;
            word-break: break-word;
        }

        .card p {
            margin: 4px 0;
            font-size: 0.92rem;
            color: #444;
            word-break: break-word;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: auto;
            padding-top: 14px;
        }

        .actions a {
            background: #142d4e;
            color: white;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 0.88rem;
        }

        .actions a:hover {
            background: #2b5894;
        }

        .actions form {
            margin: 0;
        }

        .btn-delete-trigger {
            background: #c0392b;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 0.88rem;
            cursor: pointer;
        }

        .btn-delete-trigger:hover {
            background: #e74c3c;
        }

        /* --- Delete Confirmation Pop-Up Modal --- */
        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(13, 31, 54, 0.6);
            backdrop-filter: blur(2px);
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 2000;
        }

        .modal-backdrop.show {
            display: flex;
        }

        .modal-box {
            width: 100%;
            max-width: 390px;
            background: #ffffff;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.25);
            animation: popIn 0.16s ease-out;
        }

        @keyframes popIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-title {
            margin: 0 0 8px;
            font-size: 1.2rem;
            color: #142d4e;
        }

        .modal-text {
            margin: 0 0 20px;
            font-size: 0.94rem;
            color: #4a5568;
            line-height: 1.45;
        }

        .modal-photo-name {
            font-weight: bold;
            color: #142d4e;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-cancel {
            background: #e2e8f0;
            color: #2d3748;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-cancel:hover {
            background: #cbd5e0;
        }

        .btn-confirm-delete {
            background: #c0392b;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-confirm-delete:hover {
            background: #e74c3c;
        }

        @media (max-width: 900px) {
            .gallery {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .gallery {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<nav>
    <div class="nav-left">
        <a href="{{ url('/') }}" class="nav-brand">PLMun Archives</a>
        <ul class="nav-links">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ route('photos.index') }}" class="active">Gallery</a></li>
            <li><a href="#">Events</a></li>
            <li><a href="#">School Years</a></li>
            @auth
                <li><a href="{{ route('photos.create') }}" class="nav-btn">+ Upload Photo</a></li>
            @endauth
        </ul>
    </div>

    <div class="nav-right">
        @auth
            <div class="profile-badge">
                <div class="profile-avatar">
                    {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                </div>
                <div class="profile-info">
                    <span class="profile-username">{{ Auth::user()->username }}</span>
                    <span class="profile-student-num">{{ Auth::user()->student_number }}</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        @else
            <ul class="nav-links">
                <li><a href="{{ route('login') }}">Login</a></li>
                <li><a href="{{ route('register') }}" class="nav-btn">Register</a></li>
            </ul>
        @endauth
    </div>
</nav>

<div class="container">

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <div class="gallery">

        @foreach($photos as $photo)

        <div class="card">

            <img src="{{ asset('storage/' . $photo->image) }}" alt="{{ $photo->title }}">

            <h3>{{ $photo->title }}</h3>

            <p>{{ $photo->description }}</p>

            <p>Event: {{ $photo->event }}</p>

            <p>School Year: {{ $photo->school_year }}</p>

            <div class="actions">

                <a href="{{ route('photos.edit', $photo->id) }}">
                    Edit
                </a>

                <form class="delete-form"
                      action="{{ route('photos.destroy', $photo->id) }}"
                      method="POST"
                      data-photo-title="{{ $photo->title }}">

                    @csrf
                    @method('DELETE')

                    <button type="button" class="btn-delete-trigger">Delete</button>

                </form>

            </div>

        </div>

        @endforeach

    </div>

</div>

<!-- Custom Delete Pop-Up -->
<div id="deleteModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
    <div class="modal-box">
        <h3 id="deleteModalTitle" class="modal-title">Delete Photo?</h3>
        <p class="modal-text">
            Are you sure you want to delete <span id="deletePhotoTitle" class="modal-photo-name">this photo</span>? This action cannot be undone.
        </p>
        <div class="modal-actions">
            <button type="button" id="cancelDeleteBtn" class="btn-cancel">Cancel</button>
            <button type="button" id="confirmDeleteBtn" class="btn-confirm-delete">Delete</button>
        </div>
    </div>
</div>

<script>
    const deleteModal = document.getElementById('deleteModal');
    const deletePhotoTitle = document.getElementById('deletePhotoTitle');
    const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

    let targetForm = null;

    document.querySelectorAll('.btn-delete-trigger').forEach((button) => {
        button.addEventListener('click', function () {
            targetForm = this.closest('form');
            const title = targetForm.dataset.photoTitle || 'this photo';
            deletePhotoTitle.textContent = `"${title}"`;
            deleteModal.classList.add('show');
        });
    });

    function closeModal() {
        deleteModal.classList.remove('show');
        targetForm = null;
    }

    cancelDeleteBtn.addEventListener('click', closeModal);

    confirmDeleteBtn.addEventListener('click', function () {
        if (targetForm) {
            targetForm.submit();
        }
    });

    deleteModal.addEventListener('click', function (e) {
        if (e.target === deleteModal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && deleteModal.classList.contains('show')) {
            closeModal();
        }
    });
</script>

</body>
</html>